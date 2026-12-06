<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Management System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F78F6] text-gray-800">
    <div class="min-h-screen flex">

        <!-- sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 min-h-screen p-6">
            <div class="mb-10">
                <h2 class="text-xl font-bold text-[#285B46]">
                    StudentHub
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Management System
                </p>
            </div>

            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}"  class="block px-4 py-3 rounded-lg text-sm font-medium
                   {{ request()->routeIs('dashboard') ? 'bg-[#EAF1ED] text-[#285B46]' : 'text-gray-600 hover:bg-gray-100' }}">
                    Dashboard
                </a>
                <a href="{{ route('students.index') }}"  class="block px-4 py-3 rounded-lg text-sm font-medium
                   {{ request()->routeIs('students.*') ? 'bg-[#EAF1ED] text-[#285B46]' : 'text-gray-600 hover:bg-gray-100' }}">
                    Manage Students
                </a>
            </nav>

            <div class="border-t border-gray-200 mt-10 pt-6">
                <p class="text-xs text-gray-400 mb-3">
                    ACCOUNT
                </p>

                <p class="text-sm font-semibold">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-xs text-gray-500 mb-4">
                    Administrator
                </p>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf 

                    <button type="submit" 
                        class="w-full text-left px-4 py-2 rounded-lg text-sm 
                            text-red-600 hover:bg-red-50">
                        Logout
                    </button>
                </form>

            </div>

        </aside>

        <!-- Main Content -->
        <main class="flex-1  min-w-0">
            <header class="bg-white border-b border-gray-200 px-8 py-5">
                <h1 class="text-lg font-semibold">
                    @yield('header', 'Dashboard')
                </h1>
            </header>

            <div class="p-8">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>