<nav id="navbar" class="bg-white shadow-md p-4 fixed w-full top-0 z-50 transition-all duration-300">
    <div class="flex items-center justify-between flex-wrap">
        <!-- Logo / Title -->
        <div class="flex items-center flex-shrink-0 text-red-800 ml-3">
            <h1
                class="text-4xl font-bold hover:text-red-900 transform transition-transform duration-300 hover:scale-110">
                AttendCheck
            </h1>
        </div>

        <!-- Mobile menu button -->
        <div class="block lg:hidden">
            <button
                class="flex items-center px-3 py-2 border rounded text-red-800 border-red-800 transform transition-transform duration-300 hover:scale-110 hover:border-red-700"
                onclick="toggleMenu()">
                <svg class="fill-current h-3 w-3" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <title>Menu</title>
                    <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z" />
                </svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <div class="w-full flex justify-center lg:flex lg:items-center lg:w-auto hidden lg:block text-center lg:text-left"
            id="nav-menu">
            <ul class="flex flex-col lg:flex-row lg:items-center lg:space-x-6 mt-4 mr-3 lg:mt-0">
                <li>
                    <a href="/dashboard"
                        class="flex items-center justify-center space-x-2 text-base
                {{ Request::is('dashboard') ? 'text-red-800 font-bold' : 'text-gray-600' }} hover:text-red-800 hover:underline transition-all duration-300 hover:scale-105">
                        <span>📊</span>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="/attendance"
                        class="flex items-center justify-center space-x-2 text-base
                {{ Request::is('attendance') ? 'text-red-800 font-bold' : 'text-gray-600' }} hover:text-red-800 hover:underline transition-all duration-300 hover:scale-105">
                        <span>📅</span>
                        <span>Attendance</span>
                    </a>
                </li>

                <li>
                    <a href="/schedule"
                        class="flex items-center justify-center space-x-2 text-base
                {{ Request::is('schedule') ? 'text-red-800 font-bold' : 'text-gray-600' }} hover:text-red-800 hover:underline transition-all duration-300 hover:scale-105">
                        <span>📑</span>
                        <span>Schedule</span>
                    </a>
                </li>

                <li>
                    <a href="/subject"
                        class="flex items-center justify-center space-x-2 text-base
                {{ Request::is('subject') ? 'text-red-800 font-bold' : 'text-gray-600' }} hover:text-red-800 hover:underline transition-all duration-300 hover:scale-105">
                        <span>📚</span>
                        <span>Subject List</span>
                    </a>
                </li>


                <li>
                    <a href="/studentlist"
                        class="flex items-center justify-center space-x-2 text-base
                {{ Request::is('studentlist') ? 'text-red-800 font-bold' : 'text-gray-600' }} hover:text-red-800 hover:underline transition-all duration-300 hover:scale-105">
                        <span>👥</span>
                        <span>Student List</span>
                    </a>
                </li>

               

            </ul>
        </div>

        <!-- Hello Admin and Profile -->
        <div class="hidden lg:flex items-center space-x-4 mr-4">
            <span class="text-gray-700 text-base">Hello, <a class="text-red-800">{{ Auth::user()->name ?? 'Admin' }}</a></span>
            <form action="{{ route('logout') }}" method="POST" class="flex justify-center">
                @csrf
                <button type="submit"
                    class="flex items-center justify-center space-x-2 text-red-700 hover:underline text-base transition-all duration-300 hover:scale-105">
                    <span>🚪</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</nav>

<script>

   // Add an event listener for scroll
   window.addEventListener('scroll', function () {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('bg-opacity-70', 'backdrop-blur-lg');
            navbar.classList.remove('bg-white');
        } else {
            navbar.classList.remove('bg-opacity-70', 'backdrop-blur-lg');
            navbar.classList.add('bg-white');
        }
    });

    function toggleMenu() {
        var menu = document.getElementById('nav-menu');
        menu.classList.toggle('hidden');
    }
</script>
