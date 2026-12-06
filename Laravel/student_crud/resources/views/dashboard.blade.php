@extends('layouts.app')

@section('title', 'Dashboard')

@section('header', 'Dashboard')

@section('content')

    <!-- Welcome Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Welcome back, {{ auth()->user()->name }}!
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Here's what's happening with your students today.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center px-5 py-3
                  bg-[#285B46] text-white text-sm font-medium
                  rounded-lg hover:bg-[#1C4434] transition">
            + Add New Student
        </a>

    </div>


    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">

        <!-- Total Students -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">

            <p class="text-sm text-gray-500 font-medium">
                Total Students
            </p>

            <h3 class="text-3xl font-bold text-gray-800 mt-3">
                {{ $totalStudents }}
            </h3>

            <p class="text-xs text-gray-400 mt-2">
                Registered students
            </p>

        </div>


        <!-- Total Courses -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">

            <p class="text-sm text-gray-500 font-medium">
                Total Courses
            </p>

            <h3 class="text-3xl font-bold text-gray-800 mt-3">
                {{ $totalCourses }}
            </h3>

            <p class="text-xs text-gray-400 mt-2">
                Unique courses
            </p>

        </div>

    </div>


    <!-- Recent Students -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-200">

            <div>
                <h3 class="font-semibold text-gray-800">
                    Recently Added Students
                </h3>

                <p class="text-xs text-gray-500 mt-1">
                    Latest student registrations
                </p>
            </div>

            <a href="{{ route('students.index') }}"
               class="text-sm font-medium text-[#285B46] hover:underline">
                View All
            </a>

        </div>


        @if($recentStudents->count() > 0)

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-medium">ID</th>
                            <th class="px-6 py-4 font-medium">Student Name</th>
                            <th class="px-6 py-4 font-medium">Email</th>
                            <th class="px-6 py-4 font-medium">Course</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($recentStudents as $student)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $student->id }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $student->name }}
                                </td>

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $student->email }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $student->course }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="px-6 py-12 text-center">

                <p class="text-gray-500 text-sm">
                    No students have been added yet.
                </p>

                <a href="{{ route('students.create') }}"
                   class="inline-block mt-3 text-sm text-[#285B46] font-medium hover:underline">
                    Add your first student
                </a>

            </div>

        @endif

    </div>

@endsection
