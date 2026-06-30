<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;600;800&display=swap');
        
        body {
            background: #050505;
            background-image: radial-gradient(circle at 20% 30%, #1e1b4b 0%, transparent 50%),
                              radial-gradient(circle at 80% 70%, #581c87 0%, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(40px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            padding: 50px;
            width: 100%;
            max-width: 440px;
            position: relative;
            overflow: hidden;
        }
        /* Efek garis bercahaya */
        .login-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, #8b5cf6, transparent);
        }
        h3 { color: #fff; font-weight: 800; margin-bottom: 30px; font-size: 2rem; }
        
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 16px 20px;
            color: #fff;
            transition: 0.4s;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #8b5cf6;
            box-shadow: 0 0 15px rgba(139, 92, 246, 0.3);
            color: #fff;
        }
        .btn-primary {
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            border: none;
            padding: 16px;
            border-radius: 16px;
            font-weight: 600;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(124, 58, 237, 0.4);
        }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="text-center">Welcome Back</h3>
    
    @if ($errors->any())
        <div class="alert alert-danger" style="background: transparent; border: 1px solid #ef4444; color: #f87171;">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-4">
            <input type="email" name="email" class="form-control" required placeholder="Email Address">
        </div>
        <div class="mb-4">
            <input type="password" name="password" class="form-control" required placeholder="Password">
        </div>
        <button type="submit" class="btn btn-primary w-100">Unlock Dashboard</button>
    </form>
</div>

</body>
</html>