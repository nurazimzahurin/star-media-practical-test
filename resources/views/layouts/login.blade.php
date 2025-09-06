<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login - Web</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://kit.fontawesome.com/c59d43d8f4.js" crossorigin="anonymous"></script>
</head>
<body class="min-h-screen flex flex-col bg-gradient-to-r from-blue-900 to-blue-700 text-gray-800">
    <main class="flex-grow flex items-center justify-center">
        <div class="flex flex-col md:flex-row bg-white rounded-lg shadow-lg overflow-hidden max-w-4xl w-full">
            <div class="md:w-1/2 bg-blue-50 p-8 flex flex-col justify-center">
                <h1 class="text-3xl font-bold text-blue-800 mb-4"><a href="{{ route('home') }}">Web Admin</a></h1>
                <p class="text-gray-600 text-lg">Secure access to manage consents and settings.</p>
            </div>
            <div class="md:w-1/2 p-8">
                <h2 class="text-2xl font-semibold mb-6">Let's Go!</h2>

                @if(session('status'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                        {{ session('status') }}
                    </div>
                @endif

                @if(session('login-error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                        {{ session('login-error') }}
                    </div>
                @endif

                <form action="{{ route('admin.login') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1" for="email">Email</label>
                        <input type="text" id="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1" for="password">Password</label>
                        <input type="password" id="password" name="password" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Login</button>
                </form>

                <div class="mt-4 text-sm flex justify-between">
                    <a href="{{ route('home') }}" class="text-blue-600 hover:underline">Back to Home</a>
                </div>
            </div>
        </div>
    </main>

    @include('layouts.footer')
</body>
</html>
