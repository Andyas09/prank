<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Page</title>
    <link rel="icon" type="image/png" href="{{ asset('img/Logo.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
        }

        .main {
            margin-left: 200px;
            padding: 60px 80px;
        }

        .main h1 {
            color: #4665A4;
            text-align: center;
            margin-bottom: 40px;
        }

        .profile-card {
            max-width: 400px;
            background-color: #809DD9;
            margin: 0 auto;
            padding: 30px 25px;
            border-radius: 15px;
            text-align: center;
            color: white;
        }

        .profile-card input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            background-color: white;
            box-shadow: 4px 5px 3px rgba(0, 0, 0, 0.1);
            color: black;
        }

        .edit-btn {
            background-color: #4665A4;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .edit-btn:hover {
            background-color: #365a94;
        }

        .popup {
            position: fixed;
            inset: 0;
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        .popup-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 1;
        }

        .popup-content {
            background: white;
            border-radius: 16px;
            width: 360px;
            overflow: hidden;
            animation: fadeIn 0.3s ease;
            position: relative;
            z-index: 2;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .popup-header {
            background-color: #809DD9;
            padding: 30px 0 20px;
            text-align: center;
            position: relative;
        }

        .popup-header h2 {
            color: white;
            margin-bottom: 10px;
        }

        .profile-pic {
            width: 70px;
            height: 70px;
            background: white;
            border-radius: 50%;
            overflow: hidden;
            position: absolute;
            bottom: -35px;
            left: 50%;
            transform: translateX(-50%);
            border: 2px solid #939A9C;
        }

        .popup-body {
            padding: 60px 30px 30px;
        }

        .popup-body label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        .popup-body input {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border-radius: 6px;
            border: 1px solid #ccc;
            outline: none;
            box-shadow: 0 2px 3px rgba(0, 0, 0, 0.1);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper span {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .save-btn {
            width: 100%;
            background-color: #809DD9;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 20px;
            cursor: pointer;
            color: white;
        }

        @media screen and (max-width: 768px) {
            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .popup-content {
                width: 90%;
            }
        }
    </style>
</head>

<body>
    <div id="page-wrapper">
        <x-sidebar />
        <div class="main z-0">
            <h1 class="font-bold text-2xl">Profile</h1>
            <div class="profile-card">
                <div class="flex gap-5 items-center justify-center">
                    <i class="bi bi-person-circle text-6xl"></i>
                    <h3 class="font-bold">Hallo {{ $admin->username }}</h3>
                </div><br>
                <input type="text" class="outline-none" name="name" value="{{ $admin->username }}" readonly>
                <input type="password" class="outline-none" value="********" readonly>
                <button class="edit-btn" onclick="openPopup()">Edit</button>
            </div>
        </div>
    </div>

    <!-- Popup -->
    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        <div class="popup" id="editProfilePopup">
            <div class="popup-overlay" onclick="closePopup()"></div>

            <div class="popup-content">
                <div class="popup-header">
                    <h2 class="relative bottom-3">Edit Profile</h2>
                    <span class="close-btn" onclick="closePopup()">✕</span>
                    <div class="profile-pic">
                        <i class="bi bi-person-fill text-5xl text-[#939A9C] relative top-2"></i>
                    </div>
                </div>
                <div class="popup-body">
                    <label>Nama Pengguna</label>
                    <input type="text" name="username" value="{{ $admin->username }}" required>

                    <label>Kata Sandi</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="passwordField" placeholder="Biarkan kosong jika tidak diubah">
                        <span onclick="togglePassword()"><i class="bi bi-eye-fill relative bottom-2 text-gray-400 text-xl"></i></span>
                    </div>

                    <button type="submit" class="save-btn">Simpan</button>
                </div>
            </div>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function openPopup() {
            document.getElementById("editProfilePopup").style.display = "flex";
        }

        function closePopup() {
            document.getElementById("editProfilePopup").style.display = "none";
        }

        function togglePassword() {
            const field = document.getElementById("passwordField");
            field.type = field.type === "password" ? "text" : "password";
        }
    </script>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    @endif
</body>

</html>