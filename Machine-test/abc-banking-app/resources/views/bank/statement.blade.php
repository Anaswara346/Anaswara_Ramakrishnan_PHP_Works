<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Statement</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="ng-gray-100 min-h-screen p-4">
    <div class="max-w-5xl mx-auto py-8">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Account Statement
                </h1>
            </div>

            <a href="{{ route('index') }}" class="text-blue-600 hover:underline">
                Back to Home
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                Account Information
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500">
                        Account Number
                    </p>

                    <p class="text-lg font-semibold text-gray-800 mt-1">
                        {{ $user->account_number }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Available Balance
                    </p>

                    <p class="text-lg font-semibold text-green-700 mt-1">
                        ₹{{ number_format($user->balance, 2) }}
                    </p>
                </div>
            </div>

        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">

            <div class="p-5 border-b">
                <h2 class="p-5 border-b">
                    Statement of Account
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-5 py-4">#</th>
                            <th class="px-5 py-4">DateTime</th>
                            <th class="px-5 py-4">Amount</th>
                            <th class="px-5 py-4">Type</th>
                            <th class="px-5 py-4">Details</th>
                            <th class="px-5 py-4">Balance</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($transactions as $transaction)

                            @php
                                $isCredit = in_array(
                                    $transaction->type,
                                    ['deposit', 'transfer_recieved']
                                );

                                $details = match($transaction->type) {
                                    'deposit' => 'Deposit',
                                    'withdrawal' => 'Withdraw',
                                    'transfer_sent' => 'Transfer to ' .
                                        ($transaction->relatedUser?->email ?? 'Unknown user'),
                                    'transfer_received' => 'Transfer from ' .
                                        ($transaction->relatedUser?->email ?? 'Unknown user'),
                                    default => ucfirst($transaction->type),

                                };
                            @endphp 
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4 text-gray-500">
                                    {{ $transactions->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $transaction->created_at->format('d-m-Y h:i A') }}
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-800">
                                        ₹{{ number_format($transaction->amount, 2) }}
                                </td>


                                <td class="px-5 py-4">
                                    @if($isCredit)
                                        <span class="text-green-600 font-medium">
                                            Credit
                                        </span>
                                    @else
                                        <span class="text-red-600 font-medium">
                                            Debit
                                        </span>
                                    @endif 
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $details }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-gray-800">
                                        ₹{{ number_format($transaction->balance_after, 2) }}
                                </td>
                            </tr>

                            @empty  
                                <tr>
                                    <td colspan="6" 
                                        class="px-5 py-8 text-center text-gray-500">
                                        No transactions found
                                    </td>
                                </tr>
                            @endforelse
                    </tbody>

                </table>

            </div>

            <div class="px-5 py-4 border-t border-gray-200">
                    {{ $transactions->links() }}
            </div>

        </div>

    </div>
</body>
</html>