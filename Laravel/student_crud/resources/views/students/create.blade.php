
@extends('layouts.app')

@section('title', 'Add Student')

@section('header', 'Add Student')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- Heading -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            Add New Student
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Enter the student's information below.
        </p>
    </div>

    <!-- Form Card -->
    <div class="bg-white border border-gray-200 rounded-xl p-6 sm:p-8">

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200
                        text-red-700 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.store') }}" method="POST">

            @csrf

            <!-- Name -->
            <div class="mb-5">
                <label for="name"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Student Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter student name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3
                           text-sm focus:outline-none focus:ring-2
                           focus:ring-[#285B46] focus:border-[#285B46]"
                >
            </div>

            <!-- Email -->
            <div class="mb-5">
                <label for="email"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter email address"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3
                           text-sm focus:outline-none focus:ring-2
                           focus:ring-[#285B46] focus:border-[#285B46]"
                >
            </div>

            <!-- Course -->
            <div class="mb-7">
                <label for="course"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Course
                </label>

                <input
                    type="text"
                    id="course"
                    name="course"
                    value="{{ old('course') }}"
                    placeholder="Enter course name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3
                           text-sm focus:outline-none focus:ring-2
                           focus:ring-[#285B46] focus:border-[#285B46]"
                >
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end gap-3 border-t
                        border-gray-100 pt-5">

                <a href="{{ route('students.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-gray-600
                          border border-gray-300 rounded-lg hover:bg-gray-50">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-5 py-2.5 text-sm font-medium text-white
                           bg-[#285B46] rounded-lg hover:bg-[#1C4434]
                           transition">
                    Save Student
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
