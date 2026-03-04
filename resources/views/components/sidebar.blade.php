<style>
    .sidebar {
        width: 200px;
        background-color: #809DD9;
        position: fixed;
        top: 0;
        bottom: 0;
        padding: 20px;
        color: white;
    }

    .sidebar .button,
    .logout-btn {
        display: block;
        width: 100%;
        padding: 8px;
        margin: 10px 0;
        border: none;
        background-color: white;
        color: #7a9bd7;
        border-radius: 5px;
        font-weight: bold;
        cursor: pointer;
        font-size: 15px;
    }

    .logout-btn {
        background-color: #4665A4;
        color: white;
        position: absolute;
        bottom: 20px;
        width: calc(100% - 40px);
    }

    .logout-btn:hover {
        background-color: #365080;
    }

    .header {
        font-size: 24px;
        font-weight: bold;
        text-align: center;
        color: #45649d;
        margin-bottom: 20px;
    }

    @media screen and (max-width: 768px) {

        .sidebar {
            width: 95%;
            height: 10%;
            top: 87%;
            left: 2.5%;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            flex-direction: column;
            align-items: center;
            z-index: 50;
            border-radius: 15px;
        }


        .button {
            width: 90%;
        }

        .logout-btn {
            position: relative;
            width: 90%;
            bottom: 6.5px;
            font-size: 12px;

        }

        #dropdown-menu {
            bottom: 3rem !important;
        }

        .navigasi {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
            background-color: transparent;
            position: absolute;
            bottom: -2px;
        }

        .navigasi a {
            font-size: 12px;
            position: relative;
            bottom: 0.4rem;

        }
    }
</style>

<div class="sidebar ">
    <div class="flex align-items-center flex-col logo-polda-head">
        <img src="{{ asset('img/Logo.png') }}" alt="" class="object-cover w-12 logo">
        <p class="font-bold text-sm ">BID TIK</p>
    </div>
    <div class="mt-20 navigasi">
        <div class="relative inline-block text-left mt-6 panggilan-btn" x-data="{ open: false }">
            <button onclick="toggleDropdownNav()"
                class="inline-flex bg-white items-center gap-2 px-4 md:px-11 py-2.5 md:py-3 text-[13px] md:text-sm text-[#809DD9] font-bold rounded-lg shadow focus:outline-none text-center  transition-all w-[8rem] md:w-[10rem] relative">
                Panggilan
                <svg id="dropdown-icon" class="w-5 h-5 transition-transform absolute right-4 "
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div id="dropdown-menu"
                class="absolute z-50 left-0 mt-2 w-64 bg-white border border-gray-200 rounded-xl shadow-lg scale-95 opacity-0 pointer-events-none transform transition-all duration-200 origin-top-left">
                <ul class="py-3">
                    <li>
                        <a href="{{ route('panggilan.prank') }}"
                            class="block px-5 py-2 text-sm text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition-all rounded-md">
                            📞 Prank
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('panggilan.pengaduan') }}"
                            class="block px-5 py-2 text-sm text-gray-700 hover:bg-yellow-100 hover:text-yellow-700 transition-all rounded-md">
                            📝 Pengaduan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('panggilan.informasi') }}"
                            class="block px-5 py-2 text-sm text-gray-700 hover:bg-green-100 hover:text-green-700 transition-all rounded-md">
                            ℹ️ Informasi
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <a href="{{ asset('/laporan') }}" class="button laporan-btn  text-center text-decoration-none ">Laporan</a>
        @if(auth('admin')->check() && auth('admin')->user()->role === 'admin')
            <a href="{{ route('audit_logs.index') }}" class="button laporan-btn  text-center text-decoration-none ">Log
                Audit</a>
        @endif
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn text-center text-decoration-none">Keluar</button>
        </form>
    </div>
</div>

<script>
    const menu = document.getElementById("dropdown-menu");
    const icon = document.getElementById("dropdown-icon");
    const button = document.querySelector('button[onclick="toggleDropdownNav()"]');
    let isDropdownOpen = false;
    function toggleDropdownNav() {
        menu.classList.toggle("opacity-0");
        menu.classList.toggle("pointer-events-none");
        menu.classList.toggle("scale-95");
        icon.classList.toggle("rotate-180");
        isDropdownOpen = !isDropdownOpen;
    }
    window.addEventListener('click', function (e) {
        if (isDropdownOpen && !menu.contains(e.target) && !button.contains(e.target)) {
            toggleDropdownNav();
        }
    });
</script>