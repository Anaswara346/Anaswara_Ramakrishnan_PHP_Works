@extends('layouts.app')

@section('title', 'Add New Task')

@section('content')

    <div class="max-w-3xl mx-auto">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                Create New Task
            </h1>
            <p class="text-gray-500 mt-2">
                Add a new task to your list.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-8">
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf 
                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-2">
                            Task Title
                        </label>

                        <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Enter task title"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3"
                >

                            @error('title')
                                <p class="text-red-600 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-2">
                            Description
                        </label>
                        <textarea name="description" 
                                rows="4" 
                                placeholder="Describe your task"
                                class="w-full border border-gray-300 
                                    rounded-lg px-4 py-3 
                                    focus:outline-none focus:ring-2 
                                    focus:ring-green-700">
                                {{ old('description') }}
                        </textarea>

                        @error('description')
                            <p class="text-red-600 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-2">
                            Priority
                        </label>

                        <select name="priority" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-3">
                            <option value="low" {{ old('priority') == 'low' ? 
                                    'selected' : '' }}>Low</option>

                            <option value="medium" {{ old('priority') == 'medium' ? 
                                    'selected' : '' }}>Medium</option>

                            <option value="high" {{ old('priority') == 'high' ? 
                                    'selected' : '' }}>High</option>
                        </select>

                        @error('priority')
                            <p class="text-red-600 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-medium mb-2">
                            Due Date
                        </label>

                        <input type="date"
                            name="due_date"
                            value="{{ old('due_date') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                focus:outline-none focus:ring-2 focus:ring-green-700">

                        @error('due_date')
                            <p class="text-red-600 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('tasks.index') }}"
                            class="px-5 py-3 border border-gray-300 rounded-lg">
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="bg-green-800 text-white px-5 py-3 rounded-lg hover:bg-green-900">
                             Save Task 
                        </button>
                    </div>
            </form>
        </div>

    </div>

@endsection