@extends('layouts.app')

@section('title', 'ABC BANK - Home Page')

@section('content')

    <div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <h2 class="text-xl font-semibold text-gray-700">
            Welcome, {{ $user->name }}
        </h2>
    </div>

    
    <div class="bg-white border border-gray-200 shadow-sm rounded-sm p-6">

        <div class="mb-6">
            <p class="text-sm text-gray-500">
                Account Balance
            </p>

            <h3 class="text-3xl font-semibold text-dark-700 mt-2">
                ₹ {{ number_format($user->balance, 2) }}
            </h3>
        </div>

        <div class="border-t border-gray-200 pt-5">

            <h3 class="text-sm font-semibold text-gray-700 mb-4">
                Account Details
            </h3>

            <div class="space-y-4">

                <div>
                    <p class="text-xs text-gray-500">Account Holder</p>
                    <p class="text-sm font-medium text-gray-700 mt-1">
                        {{ $user->name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500">Account Number</p>
                    <p class="text-sm font-medium text-gray-700 mt-1">
                        {{ $user->account_number }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500">Email Address</p>
                    <p class="text-sm font-medium text-gray-700 mt-1">
                        {{ $user->email }}
                    </p>
                </div>

            </div>

        </div>

    </div>


</div>

@endsection