<x-layout>
    <div class="container mx-auto p-8 bg-red-50">
        <!-- Header -->
        <div class="text-sm text-red-800 font-medium mb-6">
            Student List / <span class="font-bold">{{ $student->studentName }}'s</span> <span class="font-bold">Details & Subjects</span>
        </div>
        <h1 class="text-3xl font-bold mb-8 text-center text-red-800">Student Details</h1>

        <!-- Student Details -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-4">
            <p class="text-2xl font-semibold text-red-800 mb-2">
                <span class="text-gray-800">Student Name:</span> {{ $student->studentName }}
            </p>
        </div>

        <!-- Table for Subjects -->
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h2 class="text-xl font-semibold text-red-800 mb-4">{{ $student->studentName }}<span class="text-gray-800">'s Subjects detail</span></h2>
            <table class="table-auto w-full border-collapse border border-red-50">
                <thead>
                    <tr class="bg-red-800 text-white">
                        <th class="px-4 py-2 border border-red-50">Subject Name</th>
                        <th class="px-4 py-2 border border-red-50">Class</th>
                        <th class="px-4 py-2 border border-red-50">Year</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($student->subjects as $subject)
                        @php
                            $class = $student->classes->firstWhere('subject_id', $subject->id);
                        @endphp
                        <tr class="{{ $loop->odd ? 'bg-red-100' : 'bg-white' }}">
                            <td class="px-4 py-2 border border-red-50">{{ $subject->subjectName }}</td>
                            <td class="px-4 py-2 border border-red-50">
                                {{ $class ? $class->className : 'N/A' }}
                            </td>
                            <td class="px-4 py-2 border border-red-50">
                                {{ $class ? $class->year : 'N/A' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Back Button-->
        <div class="fixed bottom-10 left-10 p-2 bg-transparent">
            <a href="{{ route('student') }}" class="inline-block bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white px-6 py-3 rounded-full hover:bg-red-200 hover:text-red-800 hover:border hover:border-red-800 hover:scale-105 transition-all duration-300">
               < Back
            </a>
        </div>
       
    </div>
</x-layout>
