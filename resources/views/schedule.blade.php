<x-layout>
    <div class="container bg-gradient-to-r from-red-50 via-white to-red-50 p-6 shadow-lg rounded-xl space-y-6">

        <!-- Header -->
        <div class="text-sm text-red-800 font-medium mb-6">
            Schedule / <span class="font-bold">Classes Schedule</span>
        </div>

        <!-- Title -->
        <h1 class="text-4xl font-bold mb-8 text-center text-red-800 tracking-wide">Classes Schedule 📑</h1>

        <!-- Table -->
        <table class="min-w-full table-auto rounded-lg overflow-hidden shadow-md bg-white">
            <thead>
                <tr class="bg-red-800 hover:bg-red-700 transition duration-300">
                    <th class="border border-red-50 p-3 text-white">Subject</th>
                    <th class="border border-red-50 p-3 text-white">Class</th>
                    <th class="border border-red-50 p-3 text-white">Year</th>
                    <th class="border border-red-50 p-3 text-white">Schedule</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subjects as $subject)
                    @foreach($subject->classes as $class)
                        <tr class="{{ $loop->parent->odd ? ($loop->odd ? 'bg-red-100' : 'bg-white') : ($loop->odd ? 'bg-white' : 'bg-red-100') }} hover:bg-red-50 transition duration-300">
                            <td class="border border-red-50 p-3 text-center text-gray-800">{{ $subject->subjectName }}</td>
                            <td class="border border-red-50 p-3 text-center text-gray-800">{{ $class->className }}</td>
                            <td class="border border-red-50 p-3 text-center text-gray-800">{{ $class->year }}</td>
                            <td class="border border-red-50 p-3 text-center text-gray-800">
                                @foreach($class->schedules as $schedule)
                                    <p class="text-sm text-gray-700">{{ $schedule->day }} - {{ $schedule->startTime }} to {{ $schedule->endTime }}</p>
                                @endforeach
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>

    </div>
</x-layout>
