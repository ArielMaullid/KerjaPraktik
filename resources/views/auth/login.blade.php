<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
    <title>Presensi Kecamatan Kadudampit</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/icon/192x192.png') }}">

    <!-- Materialize CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">

    <!-- Your custom styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <!-- Custom CSS for blue button -->
    <style>
        .btn-blue {
            background-color: #2196F3;
            color: white;
        }

        .btn-blue:hover {
            background-color: #1976D2;
        }

        .form-links a {
            font-size: 14px;
            text-decoration: none;
        }

        .form-links {
            display: flex;
            justify-content: space-between;
        }

        /* Modal Styles */
        #adminModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease-in-out;
        }

        .modal-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            animation: slideUp 0.5s ease-out;
        }

        .modal-content h4 {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .modal-content input {
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            width: 100%;
        }

        .modal-content .btn {
            width: 100%;
            margin-top: 10px;
        }

        .modal-content .btn-secondary {
            background-color: #bbb;
        }

        /* Animation for Modal */
        @keyframes fadeIn {
            0% {
                opacity: 0;
            }

            100% {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            0% {
                transform: translateY(20px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Toast Styles */
        .toast {
            background-color: #f44336;
            /* Red color */
            color: white;
            font-weight: bold;
        }
    </style>
</head>

<body class="bg-white">

    <!-- loader -->
    <div id="loader" style="display:none;">
        <div class="spinner-border text-primary" role="status"></div>
    </div>
    <!-- * loader -->

    <!-- App Capsule -->
    <div id="appCapsule" class="pt-0">

        <div class="login-form mt-1">
            <div class="section">
                <img src="{{ asset('assets/img/login/icon-login.png') }}" alt="image" class="form-image">
            </div>
            <div class="section mt-1">
                <h1 class="center-align">LOGIN</h1>
                <h4 class="center-align">KANTOR KECAMATAN KADUDAMPIT</h4>
            </div>
            <div class="section mt-1 mb-5">
    @if (Session::has('warning'))
    {{-- PERBAIKAN DIMULAI DI SINI --}}
    <div class="alert alert-danger mb-2" role="alert" style="background-color: #dc3545; color: white; padding: 10px; border-radius: 8px; font-weight: 500; display: flex; align-items: center; justify-content: center;">
        <ion-icon name="warning-outline" style="font-size: 20px; margin-right: 8px;"></ion-icon>
        {{ Session::get('warning') }}
    </div>
    {{-- PERBAIKAN SELESAI DI SINI --}}
    @endif
    <form action="/proseslogin" method="POST">
        @csrf
        <div class="input-field">
            <input type="text" name="nik" id="nik" class="validate" required>
            <label for="nik">NIK</label>
        </div>

        <div class="input-field">
            <input type="password" class="validate" id="password" name="password" required>
            <label for="password">Password</label>
        </div>

        <div class="form-links mt-2">
            <div><a href="page-forgot-password.html" class="text-muted">Lupa Password?</a></div>
        </div>
        <div class="form-button-group">
            <button type="submit" class="btn waves-effect waves-light btn-block btn-large btn-blue">Log in</button>
        </div>
    </form>
</div>
        </div>
    </div>
    <!-- * App Capsule -->

    <!-- ///////////// Js Files ////////////////////  -->
    <!-- Jquery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <!-- Materialize JS-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>