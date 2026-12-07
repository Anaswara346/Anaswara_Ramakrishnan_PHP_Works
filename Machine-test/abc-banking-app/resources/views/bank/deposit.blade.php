<!DOCTYPE html>
<html>
<head>
    <title>Deposit Money</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
    
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    
    <div class="bg-white p-7 rounded-xl w-full max-w-md">

        <h2 class="text-2xl font-bold mb-6">Deposit Money</h2>

        <form action="{{ route('deposit.store') }}" method="POST">

            @csrf

            <label class="font-medium">
                Enter Amount
            </label>

            <input
                type="number"
                name="amount"
                step="0.01"
                min="0.01"
                placeholder="Enter deposit amount"
                class="w-full border rounded-lg p-3 mb-4"
            >

            @error('amount')
                <p class="text-red-500 text-sm mb-3">
                    {{ $message }}
                </p>
            @enderror

            <button
                type="submit"
                class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700"
            >
                Deposit
            </button>

        </form>

        <a href="{{ route('index') }}"
           class="block text-center mt-4 text-blue-600">
            Back to Home
        </a>

    </div>

</body>
</html>