
@extends('layouts.app')

@section('title', 'Student Details')
@section('header', 'Student Details')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- Page Heading -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Student Information
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                View the details of this student.
            </p>
        </div>

        <a href="{{ route('students.index') }}"
           class="text-sm text-gray-600 hover:text-[#285B46]">
            Back to Students
        </a>
    </div>

    <!-- Student Details Card -->
    <div class="bg-white border border-gray-200 rounded-xl p-6">

        <div class="mb-6 pb-5 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">
                {{ $student->name }}
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Student ID : {{ $student->id }}
            </p>
        </div>

        <div class="space-y-5">

            <div>
                <p class="text-sm text-gray-500 mb-1">Full Name</p>
                <p class="text-sm font-medium text-gray-800">
                    {{ $student->name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Email Address</p>
                <p class="text-sm font-medium text-gray-800">
                    {{ $student->email }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Course</p>
                <p class="text-sm font-medium text-gray-800">
                    {{ $student->course }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Created At</p>
                <p class="text-sm font-medium text-gray-800">
                    {{ $student->created_at->format('d M Y, h:i A') }}
                </p>
            </div>

        </div>

        <!-- Actions -->
        <div class="flex items-center gap-3 mt-8 pt-5 border-t border-gray-200">

            <a href="{{ route('students.edit', $student->id) }}"
               class="px-4 py-2 text-sm font-medium text-white bg-[#285B46] rounded-md hover:bg-[#1C4434]">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-md hover:bg-gray-200">
                Back
            </a>

        </div>

    </div>

</div>

@endsection
