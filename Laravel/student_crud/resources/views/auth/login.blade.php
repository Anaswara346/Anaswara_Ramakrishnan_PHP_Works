
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - StudentHub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F7F8F6] flex items-center justify-center px-4">

    <div class="w-full max-w-md">

        <!-- Branding -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-[#285B46]">
                StudentHub
            </h1>
            <p class="text-sm text-gray-500 mt-2">
                Student Management System
            </p>
        </div>

        <!-- Login Card -->
        <div class="bg-white border border-gray-200 rounded-xl p-8">

            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800">
                    Admin Login
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Sign in to access your dashboard.
                </p>
            </div>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-md p-3 mb-5">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <!-- Email -->
                <div class="mb-5">
                    <label for="email"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#285B46] focus:border-[#285B46]"
                    >
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#285B46] focus:border-[#285B46]"
                    >
                </div>

                <!-- Login Button -->
                <button
                    type="submit"
                    class="w-full bg-[#285B46] text-white py-2.5 rounded-md text-sm font-medium hover:bg-[#1C4434] transition"
                >
                    Sign In
                </button>

            </form>

        </div>

        <p class="text-center text-xs text-gray-400 mt-6">
            StudentHub &copy; {{ date ('Y') }}
        </p>

    </div>

</body>
</html>
