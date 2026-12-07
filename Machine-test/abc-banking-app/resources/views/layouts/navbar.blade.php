<nav class="bg-white-100 border-b shadow-sm">

    <div class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">

        <a href="{{ route('index') }}"class="text-xl font-bold ">
            ABC BANK
        </a>

        <div class="flex items-center gap-6 text-sm font-medium">

            <a href="{{ route('index') }}"
               class="flex items-center gap-1.5 text-dark-100 hover:text-blue-500 transition">
                
                Home
            </a>

            <a href="{{ route('deposit') }}"
               class="flex items-center gap-1.5 text-dark-100 hover:text-blue-500 transition">
                
                Deposit
            </a>

            <a href="{{ route('withdraw') }}"
               class="flex items-center gap-1.5 text-dark-100 hover:text-blue-500 transition">              
                Withdraw
            </a>

            <a href="{{ route('transfer') }}"
               class="flex items-center gap-1.5 text-dark-100 hover:text-blue-500 transition">
                
                Transfer
            </a>

            <a href="{{ route('statement') }}"
               class="flex items-center gap-1.5 text-dark-100 hover:text-blue-500 transition">
                
                Statement
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="flex items-center gap-1.5 text-dark-100 hover:text-blue-500 transition">

                    

                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>
