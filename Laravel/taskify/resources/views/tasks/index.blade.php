
@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')

<div class="max-w-5xl mx-auto px-6 py-10">

    @if(session('success'))
        <div class="bg-green-50 text-green-800 border border-green-200 rounded-lg p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                My Tasks
            </h1>

            <p class="text-gray-500 mt-2">
                Manage your daily activities.
            </p>
        </div>

        <a href="{{ route('tasks.create') }}"
           class="bg-green-800 text-white px-5 py-3 rounded-lg hover:bg-green-900">
            + Add Task
        </a>

    </div>
     <!-- Search and Filters -->
    <form action="{{ route('tasks.index') }}" method="GET"
        class="bg-white border border-gray-200 rounded-xl p-5 mb-6">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- Search -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Search Tasks
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search by title..."
                    class="w-full border border-gray-300 rounded-lg px-4 py-3"
                >
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Task Status
                </label>

                <select name="status"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3">

                    <option value="" {{ $status === '' || $status === null ? 'selected' : '' }}>
                        All Tasks
                    </option>

                    <option value="0" {{ $status === '0' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="1" {{ $status === '1' ? 'selected' : '' }}>
                        Completed
                    </option>

                </select>
            </div>

            <!-- Priority Filter -->
            <div>
                <label class="block text-sm font-medium mb-2">
                    Priority
                </label>

                <select name="priority"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3">

                    <option value="">All Priorities</option>

                    <option value="low" {{ $priority === 'low' ? 'selected' : '' }}>
                        Low
                    </option>

                    <option value="medium" {{ $priority === 'medium' ? 'selected' : '' }}>
                        Medium
                    </option>

                    <option value="high" {{ $priority === 'high' ? 'selected' : '' }}>
                        High
                    </option>

                </select>
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-4">

            <a href="{{ route('tasks.index') }}"
            class="px-5 py-3 border border-gray-300 rounded-lg hover:bg-gray-50">
                Clear Filters
            </a>

            <button type="submit"
                    class="bg-green-800 text-white px-6 py-3 rounded-lg hover:bg-green-900">
                Apply Filters
            </button>

        </div>

    </form>

    <div class="space-y-4">

        @forelse($tasks as $task)
           

            <div class="bg-white border border-gray-200 rounded-xl p-5 flex justify-between items-center gap-6">

                <!-- Task Details -->
                <div class="flex-1">

                    <h2 class="text-lg font-semibold text-gray-800">
                        {{ $task->title }}
                    </h2>

                    <p class="text-gray-500 mt-1">
                        {{ $task->description }}
                    </p>

                    <p class="text-sm text-gray-400 mt-2">
                        Priority: {{ ucfirst($task->priority) }}
                    </p>

                    @if($task->due_date) 
                        <p class="text-sm text-gray-400 mt-1">
                            Due_Date: {{ $task->due_date }}
                        </p>

                    @if(!$task->is_completed && $task->due_date < now()->toDateString())

                        <span class="inline-block mt-2 text-xs font-medium px-3 py-1 rounded-full 
                            bg-red-50 text-red-700">
                            Overdue
                        </span>
                    @elseif(!$task->is_completed)

                            <span class="inline-block mt-2 text-xs font-medium
                                        px-3 py-1 rounded-full
                                        bg-blue-50 text-blue-700">
                                Upcoming
                            </span>

                        @endif

                    @endif

                    @if($task->due_date)
                        <p class="text-sm text-gray-400 mt-1">
                            Due Date: {{ $task->due_date }}
                        </p>
                    @endif

                </div>

                <!-- Status and Actions -->
                <div class="flex flex-col items-end gap-4">

                    <div class="flex items-center gap-2">

                    <form action="{{ route('tasks.toggleStatus', $task->id) }}"
                        method="POST">

                        @csrf
                        @method('PATCH')

                        <label class="flex items-center gap-2 cursor-pointer">

                            <input
                                type="checkbox"
                                onchange="this.form.submit()"
                                {{ $task->is_completed ? 'checked' : '' }}
                                class="w-5 h-5 accent-green-700 cursor-pointer"
                            >

                            <span class="text-sm font-medium {{ $task->is_completed ? 'text-green-700' : 'text-gray-500' }}">
                                {{ $task->is_completed ? 'Completed' : 'Mark as complete' }}
                            </span>

                        </label>

                    </form>

                </div>

                    <div class="flex items-center gap-4">

                        <!-- Edit -->
                        <a href="{{ route('tasks.edit', $task->id) }}"
                           class="text-green-800 font-medium hover:text-green-600">
                            Edit
                        </a>

                        <!-- Delete -->
                        <form action="{{ route('tasks.destroy', $task->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this task?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="text-red-600 font-medium hover:text-red-800">
                                Delete
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">
                <p class="text-gray-500">
                    No tasks found. Start by adding your first task!
                </p>
            </div>

        @endforelse

    </div>

</div>

@endsection
