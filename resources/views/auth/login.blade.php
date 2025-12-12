<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pizza Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #1A0800;
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: rgba(26, 8, 0, 0.8);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            border: 1px solid #FF7A00;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 122, 0, 0.1), transparent);
            transform: rotate(45deg);
            z-index: -1;
        }

        .logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo h1 {
            background: linear-gradient(261.69deg, #FF6432 12.12%, #FFA228 86.72%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2.5rem;
            font-weight: 800;
        }

        .login-form h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #fff;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #ccc;
            font-size: 0.9rem;
        }

        .form-group input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #333;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: #FF7A00;
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 122, 0, 0.2);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 0.9rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #ccc;
        }

        .remember-me input {
            width: 18px;
            height: 18px;
            accent-color: #FF7A00;
        }

        .forgot-password {
            color: #FF7A00;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: #ff9a4d;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(261.69deg, #FF6432 12.12%, #FFA228 86.72%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 25px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 122, 0, 0.3);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
            color: #666;
            font-size: 0.9rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #333;
            margin: 0 15px;
        }

        .social-login {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 25px;
        }

        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px;
            border: 2px solid #333;
            border-radius: 10px;
            background: transparent;
            color: #fff;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .social-btn:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: #555;
        }

        .social-btn i {
            font-size: 1.2rem;
        }

        .signup-link {
            text-align: center;
            color: #ccc;
            font-size: 0.9rem;
        }

        .alert {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #c62828;
        }
        
        .alert-danger {
            background-color: #ffebee;
            border-color: #c62828;
        }

        .signup-link a {
            color: #FF7A00;
            text-decoration: none;
            font-weight: 500;
            margin-left: 5px;
            transition: color 0.3s ease;
        }

        .signup-link a:hover {
            color: #ff9a4d;
        }

        @media (max-width: 576px) {
            .login-container {
                padding: 30px 20px;
            }

            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .forgot-password {
                width: 100%;
                text-align: right;
            }
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="logo">
        <h1>PizzaShop</h1>
    </div>

    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf
        <h2>Welcome Back!</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>

        <div class="form-options">
            <label class="remember-me">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                Remember me
            </label>
        </div>

        <button type="submit" class="login-btn">Login</button>
        <div class="forgot-password" style="display: flex; justify-content: space-between; margin-top: 15px;">
            <a href="{{ route('password.request') }}">Forgot Password?</a>
            <span>Don't have an account? <a href="{{ route('register') }}" style="color: #FF7A00; font-weight: 500;">Register</a></span>
        </div>

        <div class="divider">or continue with</div>

        <div class="social-login">
            <button type="button" class="social-btn">
                <i class="fab fa-google"></i>
                Continue with Google
            </button>
            <button type="button" class="social-btn">
                <i class="fab fa-facebook-f"></i>
                Continue with Facebook
            </button>
        </div>

        <p class="signup-link">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
    </form>
</div>
</body>
</html>
