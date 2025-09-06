<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'My Website')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://kit.fontawesome.com/c59d43d8f4.js" crossorigin="anonymous"></script>
</head>
<body class="min-h-screen flex flex-col bg-gray-100 text-gray-800">
    <nav class="bg-blue-900 text-white shadow p-4">
        <div class="flex justify-between items-center">
            <div class="hidden md:flex space-x-4">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                @endauth
            </div>

            <div class="md:hidden">
                <button id="mobileMenuButton" class="focus:outline-none text-2xl">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <div class="relative hidden md:block">
                <button id="menuButton" class="focus:outline-none">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <div id="menuDropdown" class="absolute right-0 mt-2 w-40 bg-white border rounded shadow-lg hidden">
                    @auth
                        <a href="{{ route('logout') }}" class="text-blue-600 block px-4 py-2 hover:bg-gray-100" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-blue-600 block px-4 py-2 hover:bg-gray-100">Admin Login</a>
                    @endauth
                    <a href="{{ route('terms') }}" class="text-blue-600 block px-4 py-2 hover:bg-gray-100">Terms of Service</a>
                    <a href="{{ route('privacy') }}" class="text-blue-600 block px-4 py-2 hover:bg-gray-100">Privacy Policy</a>
                </div>
            </div>
        </div>

        <!-- Mobile dropdown menu -->
        <div id="mobileMenu" class="mt-2 hidden md:hidden flex flex-col space-y-2">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            @auth
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            @endauth
            @auth
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            @else
                <a href="{{ route('login') }}">Admin Login</a>
            @endauth
            <a href="{{ route('terms') }}">Terms of Service</a>
            <a href="{{ route('privacy') }}">Privacy Policy</a>
        </div>
    </nav>

    <main class="flex-grow">
        <div class="container mx-auto p-4 min-h-[calc(100vh-4rem-4rem)]">
            @yield('content')
        </div>
    </main>

    @include('layouts.footer')

    @includeWhen((!in_array(Route::currentRouteName(), ['privacy', 'terms']) && !auth()->check()), 'consent')

    <script>
        function storeConsent(accept = true) {
            let guid = crypto.randomUUID();
            let consentVersion = document.getElementById("consentVersion").value;

            return axios.post("{{ route('consent') }}", { accept: accept, guid: guid, version: consentVersion }, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                console.log("storeConsent SUCCESS: ", response);
                return true;
            })
            .catch(response => {
                console.log("storeConsent ERROR: ", response);
                return false;
            });
        }
        function getConsent() {
            return axios.get("{{ route('check-consent') }}")
            .then(response => {
                console.log("getConsent SUCCESS: ", response);
                if (!response.data.valid) {
                    return false;
                }

                return true;
            })
            .catch(response => {
                console.log("getConsent ERROR: ", response);
                return false;
            });
        }
    </script>
</body>
</html>
