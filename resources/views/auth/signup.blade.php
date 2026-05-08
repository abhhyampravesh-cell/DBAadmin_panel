<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Signup - ArdhSainik</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body {
            background-color: #f4f7fe;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: #2b3674;
            padding: 40px 0;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 450px;
        }
        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .auth-header h1 {
            font-size: 24px;
            font-weight: 700;
            color: #4318FF;
            margin-bottom: 5px;
        }
        .auth-header p {
            font-size: 14px;
            color: #a3aed1;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #2b3674;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            outline: none;
            transition: all 0.3s;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #4318FF;
            box-shadow: 0 0 0 3px rgba(67, 24, 255, 0.1);
        }
        .btn-primary {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            background-color: #4318FF;
            color: white;
            border: none;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-primary:hover {
            background-color: #3311db;
            box-shadow: 0px 4px 12px rgba(67, 24, 255, 0.2);
        }
        .auth-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #a3aed1;
        }
        .auth-footer a {
            color: #4318FF;
            text-decoration: none;
            font-weight: 600;
        }
        .alert {
            padding: 12px;
            background-color: #fee2e2;
            color: #dc2626;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-ul {
            margin-left: 20px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <div class="auth-card">
        <div class="auth-header">
            <h1>DBA</h1>
            <p>Create Admin Account</p>
        </div>

        @if($errors->any())
            <div class="alert">
                <strong>Whoops! Something went wrong.</strong>
                <ul class="alert-ul">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.signup') }}">
            @csrf
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="John Doe">
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="admin@example.com">
            </div>

            <div class="form-group">
                <label>Mobile Number (Optional)</label>
                <input type="text" name="mobile" class="form-control" value="{{ old('mobile') }}" placeholder="1234567890">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn-primary">Sign Up</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="{{ route('admin.login') }}">Sign In</a>
        </div>
    </div>

</body>
</html>
