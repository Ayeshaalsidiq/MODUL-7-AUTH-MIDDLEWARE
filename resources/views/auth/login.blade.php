<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            /* Animasi Gradient Bergerak */
            background: linear-gradient(-45deg, #1a202c, #6610f2, #20c997, #0d6efd);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Glassmorphism Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 50px 40px;
            width: 100%;
            max-width: 420px;
            color: white;
            /* Animasi Masuk */
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-header i {
            font-size: 3rem;
            background: -webkit-linear-gradient(#20c997, #6610f2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
        }

        /* Input Styling */
        .input-group-text {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            border-radius: 15px 0 0 15px !important;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white !important;
            padding: 15px;
            border-radius: 0 15px 15px 0 !important;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.25);
            box-shadow: none;
            transform: translateX(5px);
            /* Efek geser dikit pas diklik */
        }

        /* Button Styling */
        .btn-glow {
            background: linear-gradient(90deg, #6610f2, #20c997);
            border: none;
            color: white;
            padding: 15px;
            border-radius: 15px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }

        .btn-glow:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(32, 201, 151, 0.4);
            color: white;
        }

        .alert-glass {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #ffb3b3;
            border-radius: 15px;
            font-size: 0.9rem;
        }

        .footer-text {
            margin-top: 30px;
            text-align: center;
            font-size: 0.8rem;
            opacity: 0.6;
        }
    </style>
</head>

<body>

    <div class="glass-card">
        <div class="login-header">
            <i class="bi bi-rocket-takeoff-fill mb-3 d-inline-block"></i>
            <h2 class="fw-bold">Welcome Back!</h2>
            <p class="small text-white-50">Silakan login untuk melanjutkan</p>
        </div>

        @if($errors->any())
        <div class="alert alert-glass d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>{{ $errors->first() }}</div>
        </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="input-group mb-4">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>

            <div class="input-group mb-4">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button type="submit" class="btn btn-glow w-100 mt-2">
                MASUK SEKARANG <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>

        <div class="footer-text">
            &copy; 2025 Multi-Auth System. <br>Admin • Penjual • Pembeli
        </div>
    </div>

</body>

</html>