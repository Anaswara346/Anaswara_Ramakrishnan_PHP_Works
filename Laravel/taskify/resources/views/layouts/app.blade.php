<!DOCTYPE html>
<html lang="en" class="overscroll-none">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Taskify')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4">
    </script>
</head>
<body class="min-h-screen bg-stone-50 text-gray-800">

    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-green-800">
                Taskify
            </a>
           
            <div class="flex gap-6 text-sm font-medium">
                 <a href="{{ route('dashboard') }}" class="hover:text-green-700">
                    Dashboard
                </a>
                <a href="/tasks" class="hover:text-green-700">
                    All Tasks 
                </a>
                <a href="/tasks/create" class="hover:text-green-700">
                    Add Task
                </a>
            </div>

        </div>
        
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-10">
        @yield('content')
    </main>

    <footer class="text-center text-sm text-gray-500 py-6">
        Taskify &copy; {{ date('Y') }}
    </footer>
        
</body>
</html>