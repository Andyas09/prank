<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Page</title>
    <link rel="icon" type="image/png" href="{{ asset('img/Logo.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

</head>

<body class="flex flex-col items-center justify-center min-h-screen bg-white">
    <div class="flex flex-col items-center mb-6 ">
        <img src="{{ asset('img/Logo.png') }}" alt="Logo BID TIK" class="w-16 mb-2">
        <h1 class="text-[#4665A4] font-bold text-sm tracking-wide ">BID TIK</h1>
    </div>
    <div class="bg-[#809DD9] p-5 rounded-2xl shadow-md w-80 sm:w-80 text-center">
        <h2 class="text-white text-xl font-bold mb-9 mt-9">Masuk Akun</h2>

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div class="text-left">
                <label class="block text-white text-sm mb-1">Nama Pengguna</label>
                <input type="text" name="username"
                    placeholder="Masukkan username anda..."
                    required
                    class="w-full px-3 py-2 outline-none rounded-md bg-[#E8F0FE] text-gray-700 placeholder:italic placeholder:font-normal focus:ring-blue-200">
            </div>
            <div class="text-left relative">
                <label class="block text-white text-sm mb-1">Kata Sandi</label>
                <input type="password" name="password"
                    placeholder="Masukkan password anda..."
                    required
                    class="w-full px-3 outline-0 py-2 rounded-md bg-[#E8F0FE] text-gray-700 placeholder:italic placeholder:font-normal focus:ring-blue-200">
                <i class="bi bi-eye-slash-fill absolute right-3 top-8 text-gray-400 cursor-pointer toggle-password"></i>
            </div>

            <!-- Turnstile (opsional) -->
            <!--
            <div class="cf-turnstile" data-sitekey="{{ env('TURNSTILE_SITE_KEY') }}"></div>
            -->

            <!-- Tombol Login -->
             <br>
            <button type="submit"
                class="w-full bg-white text-[#4665A4] mt-10 font-bold py-2 rounded-md hover:bg-gray-200 transition relative bottom-3">
                Masuk
            </button>

            @error('login')
            <div class="text-[#C04E4E] font-medium mt-2">{{ $message }}!</div>
            @enderror
        </form>
    </div>

    <!-- SweetAlert -->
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

    <script>
        const togglePassword = document.querySelector('.toggle-password');
        const passwordInput = document.querySelector('input[name="password"]');

        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            togglePassword.classList.toggle('bi-eye');
            togglePassword.classList.toggle('bi-eye-slash-fill');
        });
    </script>
</body>
</html>