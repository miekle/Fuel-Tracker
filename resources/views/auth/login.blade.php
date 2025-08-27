<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FuelTracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('{{ asset('images/bacolod.jpg') }}') center/cover no-repeat;
            position: relative;
        }

        /* Dark overlay on background for readability */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.45);
        }

        .login-container {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: row;
            width: 850px;
            max-width: 95%;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            background: #fff;
        }

        .login-left {
            flex: 1;
            background: rgba(255, 255, 255, 0.2); /* light, see-through white */
            backdrop-filter: blur(12px);          /* frosted blur */
            -webkit-backdrop-filter: blur(12px);  /* Safari support */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            color: white;
            text-align: center;
        }

        .login-left::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.5);
        }

        .login-left-content {
            position: relative;
            text-align: center;
            color: #fff;
            z-index: 1;
        }

        .login-left-content img {
            width: 150px;
            margin-bottom: 1rem;
        }

        .login-left-content h1 {
            font-size: 2rem;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .login-right {
            flex: 1;
            padding: 3rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            text-align: center;
            margin-bottom: 2rem;
            font-weight: 700;
            color: #343a40;
        }

        .form-control {
            border-radius: 50px;
            padding: 0.7rem 1.2rem;
        }

        .btn-custom {
            background-color: #ffc107;
            border: none;
            color: #212529;
            font-weight: 600;
            border-radius: 50px;
            padding: 0.75rem 0;
            transition: all 0.3s ease-in-out;
        }

        .btn-custom:hover {
            background-color: #e0a800;
            color: #fff;
            transform: scale(1.03);
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .login-left {
                height: 180px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left side with logo and title -->
        <div class="login-left">
            <div class="login-left-content">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
                <h1>Fuel<span style="color:#ffc107;">Tracker</span></h1>
            </div>
        </div>

        <!-- Right side with login form -->
        <div class="login-right">
            <h2>Login</h2>

            @if(session('error'))
                <div class="alert alert-danger text-center">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-custom w-100">Login</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
