<div class="navbar bg-base-100 shadow-sm">
    <div class="navbar-start">
        <div class="dropdown">
            <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                </svg>
            </div>
        </div>
        <a href="{{ route('home') }}" class="flex items-center px-2">
            <img src="{{ asset('assets/images/logo_bengkod.svg') }}" alt="BengTix" class="h-8" />
        </a>
    </div>

    <div class="navbar-center hidden lg:flex">
        <form action="{{ route('home') }}" method="GET">
            <input type="text" name="search" value="{{ request('search') }}" class="input input-bordered w-72" placeholder="Cari Event..." />
        </form>
    </div>

    <div class="navbar-end gap-2">
        @guest
            <a href="{{ route('login') }}" class="btn bg-blue-900 text-white hover:bg-blue-800">Login</a>
            <a href="{{ route('register') }}" class="btn text-blue-900 border-blue-900 bg-white hover:bg-blue-50">Register</a>
        @endguest

        @auth
            <div class="dropdown dropdown-end">
                <div tabindex="0" role="button" class="btn btn-ghost">
                    Halo, {{ Auth::user()->name }}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <ul tabindex="0" class="mt-3 z-[1] p-2 shadow menu menu-sm dropdown-content bg-base-100 rounded-box w-52">
                    @if (Auth::user()->role === 'admin')
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('orders.index') }}" class="justify-between">
                            Riwayat Pembelian
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        @endauth
    </div>
</div>
