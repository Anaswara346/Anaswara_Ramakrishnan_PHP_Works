@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">
        Dashboard
    </h1>

    <p class="text-gray-500 mt-2">
        Here's an overview of your tasks.
    </p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <p class="text-sm text-gray-500">Total Tasks</p>
        <h2 class="text-3xl font-bold mt-3">
            {{ $totalTasks }}
        </h2>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <p class="text-sm text-gray-500">Completed</p>
        <h2 class="text-3xl font-bold text-green-700 mt-3">
            {{ $completedTasks }}
        </h2>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <p class="text-sm text-gray-500">Pending</p>
        <h2 class="text-3xl font-bold text-blue-700 mt-3">
            {{ $pendingTasks }}
        </h2>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <p class="text-sm text-gray-500">Overdue</p>
        <h2 class="text-3xl font-bold text-red-600 mt-3">
            {{ $overdueTasks }}
        </h2>
    </div>

</div>

<div class="bg-white border border-gray-200 rounded-xl p-6 mt-6">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-gray-800">
            Completion Progress
        </h2>

        <span class="text-lg font-bold text-green-700">
            {{ $completionRate }}%
        </span>
    </div>

    <div class="w-full bg-gray-100 rounded-full h-3">
        <div
            class="bg-green-700 h-3 rounded-full"
            style="width: {{ $completionRate }}%"
        ></div>
    </div>

    <p class="text-sm text-gray-500 mt-3">
        You have completed {{ $completedTasks }}
        out of {{ $totalTasks }} tasks.
    </p>

</div>

<div class="mt-8">
    <a href="{{ route('tasks.index') }}"
       class="inline-block bg-green-800 hover:bg-green-900 text-white px-5 py-3 rounded-lg font-medium">
        View All Tasks
    </a>
</div>

@endsection