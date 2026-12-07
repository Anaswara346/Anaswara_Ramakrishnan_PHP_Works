<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ABC BANK</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    
<div class="min-h-screen flex items-center justify-center px-4 border-b ">

    <div class="w-full max-w-sm">
        <h1 class="text-center text-xl font-semibold text-gray-700 mb-5">
            ABC BANK
        </h1>

        <div class="bg-white border border-gray-200 shadow-sm p-6">

            <h2 class="text-sm font-medium text-gray-700 mb-5">
                Login to your account
            </h2>

            @if(session('success'))
                <div class="bg-green-50 text-green-700 p-3 text-sm mb-4 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">

                @csrf

                <div class="mb-4">
                    <label for="email" class="block text-xs font-medium text-gray-700 mb-2">
                        Email address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter email"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-blue-500"
                        required
                    >

                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="password" class="block text-xs font-medium text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Password"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-blue-500"
                        required
                    >

                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 transition">
                    Sign in
                </button>

            </form>

        </div>

        <p class="text-center text-xs text-gray-500 mt-5">
           Don't have an account yet?

            <a href="{{ route('register') }}"
               class="text-blue-600 hover:underline font-medium">
                Sign up
            </a>
        </p>

    </div>

</div>

</body>
</html>
