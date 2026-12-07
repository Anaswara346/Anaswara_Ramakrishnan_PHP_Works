<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transfer Money</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md p-8 rounded-xl shadow-lg">

    <h1 class="text-2xl font-bold text-gray-800 mb-2">
        Transfer Money
    </h1>
        <p class="text-gray-500 mb-6">
            Transfer money to another registered user,
        </p>

        <form action="{{ route('transfer.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Recipient Email
                </label>

                <input type="text" name="email" value="{{ old('email') }}"
                        placeholder = "Enter recipient email" 
                        required 
                        class="w-full border border-gray-300 rounded-lg p-3 
                                focus:outline-none focus:ring-2 
                                focus:ring-blue-500">
                            
                @error('email')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror            
            </div>


            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Amount 
                </label>

                <input type="number" name="amount" step="0.01" min="0.01" 
                    value="{{ old('amount') }}" 
                    placeholder = "Enter transfer amount" 
                    class="w-full border border-gray-300 rounded-lg p-3 
                        focus:outline-none focus:ring-2 
                        focus:ring-blue-500">


                @error('amount')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror 
            </div>

            <button type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 
                        text-white font-semibold py-3 rounded-lg transition">
                Transfer Money 
            </button>
        </form>

        <a href="{{ route('index') }}" 
            class="block text-center text-blue-600 mt-5 hover:underline">
            Back to Home
        </a>
    </div>
    
</body>
</html>