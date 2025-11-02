<!DOCTYPE html>
<html lang="en">
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Page</title>
    <link rel="icon" type="image/png" href="{{ asset('img/Logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .logo {
            margin-bottom: 20px;
        }

        .logo img {
            width: 80px;
        }

        .logo-text {
            font-weight: bold;
            color: #4665A4;
            font-size: 14px;
            margin-top: 5px;
        }

        .login-box {
            background: #809DD9;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .login-box h2 {
            color: white;
            margin-bottom: 30px;
        }

        .input-group {
            text-align: left;
            margin-bottom: 15px;
        }

        .input-group label {
            font-size: 13px;
            color: white;
            display: block;
            margin-bottom: 5px;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
            background-color: #E8F0FE !important;
        }


        .input-group input::placeholder {
            font-style: italic;
            font-weight: lighter;
        }

        .input-group input:focus {
            outline: none;
            background-color: #e0e0e0;
        }

        .captcha {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #4665A4;
            border-radius: 6px;
            padding: 10px;
            margin: 15px 0;
            font-size: 12px;
            color: white;
            width: 70%;
            height: 2.5rem;
            position: relative;
            left: 15%;
        }

        .login-button {
            background: white;
            color: #4665A4;
            font-weight: bold;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .login-button:hover {
            background: #ddd;

        }

        .eye-icon {
            position: absolute;
            right: 10px;
            top: 35px;
            cursor: pointer;
            color: #888E9A;
        }

        .input-group.password {
            position: relative;
        }

        @media screen and (min-width: 768px) {
            body {
                padding: 2rem;
            }

        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">
            <img class="logo-bidtik mb-2" src="{{ asset('img/Logo.png') }}" alt="">
            <div class="logo-text text-center">BID TIK</div>
        </div>
        <div class="login-box" class="md:w-full ">
            <h2 class="text-center fw-bold">Masuk Akun</h2>
            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div class="input-group">
                    <label>Nama Pengguna</label>
                    <input type="text" name="username" placeholder="Masukkan username anda..." required>
                </div>
                <div class="input-group password">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" placeholder="Masukkan password anda..." required>
                </div>
                <!-- <div class="mb-3">
                    <div class="cf-turnstile" data-sitekey="{{ env('TURNSTILE_SITE_KEY') }}"></div>
                </div>
                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script> -->


                <button class="login-button" type="submit">Masuk</button>
                @error('login')
                <div style="color:#C04E4E; font-weight: 500; margin-top: 10px;">{{ $message }}!</div>
                @enderror
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil Login!',
            text: '{{ session("success") }}',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
    </script>
    @endif





</body>

</html>