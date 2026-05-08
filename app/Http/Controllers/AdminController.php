<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Visitor;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalVisits = Visitor::count();
        $recentVisits = Visitor::with(['user', 'admin'])->orderBy('created_at', 'desc')->take(5)->get();
        
        return view('admin.dashboard', compact('totalUsers', 'totalVisits', 'recentVisits'));
    }

    public function employeeDashboard()
    {
        $user = \Illuminate\Support\Facades\Auth::guard('web')->user();
        $totalVisits = Visitor::where('user_id', $user->id)->count();
        $recentVisits = Visitor::with('user')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        return view('admin.employee_dashboard', compact('totalVisits', 'recentVisits'));
    }

    public function users(Request $request)
    {
        if (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
            return redirect()->route('employee.dashboard')->with('error', 'Unauthorized access.');
        }

        $query = User::query();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('phone_num', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        $users->appends(['search' => $request->search]);

        return view('admin.users', compact('users'));
    }

    public function visitors(Request $request)
    {
        $query = Visitor::with(['user', 'admin']);

        if (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
            $query->where('user_id', \Illuminate\Support\Facades\Auth::guard('web')->id());
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('store_code', 'like', "%{$search}%")
                  ->orWhere('store_type', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('mobile', 'like', "%{$search}%")
                         ->orWhere('phone_num', 'like', "%{$search}%");
                  });
            });
        }

        $visits = $query->orderBy('created_at', 'desc')->paginate(15);
        $visits->appends(['search' => $request->search]);

        return view('admin.visitors', compact('visits'));
    }

    public function profile()
    {
        $admin = \Illuminate\Support\Facades\Auth::guard('web')->check() 
            ? \Illuminate\Support\Facades\Auth::guard('web')->user() 
            : \Illuminate\Support\Facades\Auth::guard('admin')->user();
        
        return view('admin.profile', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $isWeb = \Illuminate\Support\Facades\Auth::guard('web')->check();
        $user = $isWeb 
            ? \Illuminate\Support\Facades\Auth::guard('web')->user() 
            : \Illuminate\Support\Facades\Auth::guard('admin')->user();

        $table = $isWeb ? 'users' : 'admins';

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:'.$table.',email,' . $user->id,
            'mobile' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('mobile')) {
            $user->mobile = $request->mobile;
        }

        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->save();

        // Refresh the session to prevent automatic logout
        $guard = $isWeb ? 'web' : 'admin';
        if ($request->filled('password')) {
            \Illuminate\Support\Facades\Auth::guard($guard)->logoutOtherDevices($request->password);
        } else {
            \Illuminate\Support\Facades\Auth::guard($guard)->login($user);
        }

        return back()->with('success', 'Profile updated successfully.');
    }

    public function changeStatus($id)
{
    if (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
        return redirect()->route('employee.dashboard')->with('error', 'Unauthorized access.');
    }

    $user = User::findOrFail($id);

    $user->status = $user->status == 'active' ? 'inactive' : 'active';

    $user->save();

    return back()->with('success', 'User status updated successfully.');
}

    public function delete($id)
    {
        if (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
            return redirect()->route('employee.dashboard')->with('error', 'Unauthorized access.');
        }
        $user = User::findOrFail($id);
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    public function edit($id)
    {
        if (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
            return redirect()->route('employee.dashboard')->with('error', 'Unauthorized access.');
        }
        $user = User::findOrFail($id);
        return view('admin.edit_user', compact('user'));
    }

    public function update(Request $request, $id)
    {
        if (\Illuminate\Support\Facades\Auth::guard('web')->check()) {
            return redirect()->route('employee.dashboard')->with('error', 'Unauthorized access.');
        }
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users,email,' . $user->id,
            'mobile' => 'nullable|string|max:20',
            'status' => 'nullable|in:active,inactive',
        ]);

        $user->name = $request->name;
        if ($request->filled('email')) {
            $user->email = $request->email;
        }
        if ($request->filled('mobile')) {
            $user->mobile = $request->mobile;
        }
        if ($request->filled('status')) {
            $user->status = $request->status;
        }

        $user->save();

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }


    // for visitor

    public function deleteVisitor($id)
    {
        $visit = Visitor::findOrFail($id);
        if (\Illuminate\Support\Facades\Auth::guard('web')->check() && $visit->user_id !== \Illuminate\Support\Facades\Auth::guard('web')->id()) {
            return redirect()->route('employee.visitors')->with('error', 'Unauthorized access.');
        }
        $visit->delete();
        return back()->with('success', 'Visit deleted successfully.');
    }

    public function editVisitor($id)
    {
        $visit = Visitor::findOrFail($id);
        if (\Illuminate\Support\Facades\Auth::guard('web')->check() && $visit->user_id !== \Illuminate\Support\Facades\Auth::guard('web')->id()) {
            return redirect()->route('employee.visitors')->with('error', 'Unauthorized access.');
        }
        return view('admin.edit_visitor', compact('visit'));
    }

    public function updateVisitor(Request $request, $id)
    {
        $visit = Visitor::findOrFail($id);
        if (\Illuminate\Support\Facades\Auth::guard('web')->check() && $visit->user_id !== \Illuminate\Support\Facades\Auth::guard('web')->id()) {
            return redirect()->route('employee.visitors')->with('error', 'Unauthorized access.');
        }
        
        $request->validate([
            'store_code' => 'nullable|string|max:255',
            'store_type' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
        ]);

        if ($request->filled('store_code')) {
            $visit->store_code = $request->store_code;
        }
        if ($request->filled('store_type')) {
            $visit->store_type = $request->store_type;
        }
        if ($request->filled('remarks')) {
            $visit->remarks = $request->remarks;
        }

        if ($request->hasFile('image')) {
            $multiImage = [];
            foreach ($request->file('image') as $image) {
                $filename = uniqid(time()) . "." . $image->getClientOriginalExtension();
                $image->move(public_path("img/visits/"), $filename);
                $multiImage[] = "public/img/visits/" . $filename;
            }
            $visit->image = json_encode($multiImage);
        }

        $visit->save();

        $routePrefix = \Illuminate\Support\Facades\Auth::guard('web')->check() ? 'employee' : 'admin';
        return redirect()->route($routePrefix . '.visitors')->with('success', 'Visit updated successfully.');
    }

    // ==============================
    // GET COMPANY WISE SSI LIST
    // ==============================

    
    public function getCompanyWiseSSI(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::guard('web')->user() ?: \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if (!$user) {
            return redirect()->route('admin.login')->with('error', 'Unauthorized');
        }

        $apiUrl = "http://msmestores.com/api/v1/seller/get-district-wise-ssi-list";

        try {
            $apiResponse = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Bearer 13490|xFLClxk9fqV0fd2Qkppk64kUVXSfOaVvt5slRSWx'
            ])->get($apiUrl);

            $data = [];
            $search = $request->input('search', '');

            if ($apiResponse->successful()) {
                $apiData = $apiResponse->json();
                $ssiList = $apiData['data'] ?? [];

                if (!empty($search)) {
                    $ssiList = array_filter($ssiList, function ($item) use ($search) {
                        return str_contains(strtolower($item['company_name'] ?? ''), strtolower($search)) ||
                               str_contains(strtolower($item['username'] ?? ''), strtolower($search));
                    });
                    $ssiList = array_values($ssiList);
                }

                foreach ($ssiList as $row) {
                    $netSsi = isset($row['ama_incentive']) && is_numeric($row['ama_incentive']) ? $row['ama_incentive'] . '%' : 'NA';
                    $amaIncentive = isset($row['ama_incentive']) && is_numeric($row['ama_incentive']) ? round(($row['ama_incentive'] * 60)/100,2) . '%' : 'NA';

                    $data[] = [
                        'name' => $row['company_name'] ?? 'NA',
                        'code' => $row['username'] ?? 'NA',
                        'seller_ssi' => $netSsi,
                        'ama_ssi' => $amaIncentive,
                        'total_product' => $row['total_products'] ?? 'NA'
                    ];
                }
            } else {
                return back()->with('error', 'API Not Working. Status: ' . $apiResponse->status());
            }

            $page = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
            $perPage = 15;
            $currentItems = array_slice($data, ($page - 1) * $perPage, $perPage);
            $ssiListPaginated = new \Illuminate\Pagination\LengthAwarePaginator($currentItems, count($data), $perPage, $page, [
                'path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]);

            return view('admin.ssi_list', compact('ssiListPaginated', 'search'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error fetching SSI list: ' . $e->getMessage());
        }
    }
}
