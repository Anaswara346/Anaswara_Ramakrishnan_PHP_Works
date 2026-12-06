@extends('layouts.app')

@section('title', 'Manage Students')

@section('header', 'Manage Students')

@section('content')

    <!-- Page Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Students 
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage all registered Students
            </p>
        </div>
        <a href="{{ route('students.create') }}" 
            class="inline-flex justify-center items-center px-5 py-3 
                bg-[#285B46] text-white text-sm font-medium rounded-lg 
                hover:bg-[#1C4434] transition">
            + Add New Student
        </a>
    </div>
     <!-- Success Message -->
    @if(session('success'))

        <div class="mb-5 p-4 bg-green-50 border border-green-200
                    text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>

    @endif


    <!-- Search and Sorting -->
    <div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            <!-- Search Form -->
            <form action="{{ route('students.index') }}" method="GET">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Search Students
                </label>

                <div class="flex gap-2">

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search by name or email..."
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5
                               text-sm focus:outline-none focus:ring-2
                               focus:ring-[#285B46] focus:border-[#285B46]"
                    >

                    <button type="submit"
                            class="px-5 py-2.5 bg-[#285B46] text-white
                                   rounded-lg text-sm hover:bg-[#1C4434]">
                        Search
                    </button>

                </div>

                @if(request()->has('search') && trim(request('search')) === '')
                    <p class="text-xs text-red-600 mt-2">
                        Please enter a name or email to search.
                    </p>
                @endif

                <a href="{{ route('students.index') }}"
                   class="inline-block mt-2 text-xs text-gray-500 hover:text-[#285B46]">
                    Clear Search
                </a>

            </form>


            <!-- Sorting Form -->
            <form action="{{ route('students.index') }}" method="GET">

                <input type="hidden" name="search" value="{{ $search }}">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Sort Students
                </label>

                <div class="flex flex-wrap gap-2">

                    <select name="sort"
                            class="flex-1 min-w-0 border border-gray-300
                                   rounded-lg px-3 py-2.5 text-sm bg-white">
                        <option value="id" {{ $sort == 'id' ? 'selected' : '' }}>
                            ID
                        </option>

                        <option value="name" {{ $sort == 'name' ? 'selected' : '' }}>
                            Name
                        </option>

                        <option value="course" {{ $sort == 'course' ? 'selected' : '' }}>
                            Course
                        </option>
                    </select>

                    <select name="direction"
                            class="flex-1 min-w-0 border border-gray-300
                                   rounded-lg px-3 py-2.5 text-sm bg-white">
                        <option value="asc" {{ $direction == 'asc' ? 'selected' : '' }}>
                            Ascending
                        </option>

                        <option value="desc" {{ $direction == 'desc' ? 'selected' : '' }}>
                            Descending
                        </option>
                    </select>

                    <button type="submit"
                            class="px-5 py-2.5 bg-gray-800 text-white
                                   rounded-lg text-sm hover:bg-gray-700">
                        Apply
                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- Students Table -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="font-semibold text-gray-800">
                Student Records
            </h3>

            <p class="text-xs text-gray-500 mt-1">
                {{ $students->total() }} student records found
            </p>
        </div>


        @if($students->count() > 0)

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-50 text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-medium">ID</th>
                            <th class="px-6 py-4 font-medium">Name</th>
                            <th class="px-6 py-4 font-medium">Email</th>
                            <th class="px-6 py-4 font-medium">Course</th>
                            <th class="px-6 py-4 font-medium">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($students as $student)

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

                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <a href="{{ route('students.show', $student->id) }}"
                                           class="px-3 py-1.5 text-xs font-medium text-[#285B46] bg-[#EAF1ED] rounded-md hover:bg-[#DCE9E1]">
                                            View
                                        </a>

                                        <a href="{{ route('students.edit', $student->id) }}"
                                           class="px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 rounded-md hover:bg-blue-100">
                                            Edit
                                        </a>


                                        <form action="{{ route('students.destroy', $student->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 rounded-md hover:bg-red-100">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="px-6 py-5 border-t border-gray-200 ">
                {{ $students->links() }}
            </div>

        @else

            <div class="text-center py-12">

                <p class="text-gray-500 text-sm">
                    No students found.
                </p>

                <a href="{{ route('students.index') }}"
                   class="inline-block mt-3 text-sm text-[#285B46] hover:underline">
                    Clear filters
                </a>

            </div>

        @endif

    </div>

@endsection