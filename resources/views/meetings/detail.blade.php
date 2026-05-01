<x-layout>
    <div class="bg-gradient-to-r from-red-50 via-white to-red-50 p-4 shadow-md rounded-lg space-y-4">
        <!-- Header -->
        <div class="text-sm text-red-800 font-medium mb-6">
            Subject List / <span>{{ $meet->classes->subject->subjectName }} / <a class="font-bold">Meet Detail</a></span>
        </div>

        <label class="block text-gray-800 text-2xl font-bold">Meet Description</label>
        <div class="flex justify-between items-center">
            <p class="text-lg text-gray-800">{{ $meet->topic }}</p>
        </div>
        
        <label class="block text-gray-800 text-2xl font-bold mb-4">Semester</label>
        <p class="text-lg text-gray-800">
            Semester: {{ $meet->classes->subject->semester }}
        </p>

        <label class="block text-gray-800 text-2xl font-bold mb-4">Student List</label>

        <div class="bg-gray-50 p-6 rounded-lg shadow-lg">
        <table class="min-w-full table-auto ">
            <thead>
                <tr class="bg-red-800">
                    <th class="border p-2 text-white">Student Name</th>
                    <th class="border p-2 text-white">Attendance</th>
                </tr>
            </thead>
            <tbody>
                @foreach($meet->classes->students as $index => $student)
                    @php
                        $join = $student->joins->where('classes_id', $meet->classes_id)->first();
                        $attendance = $join ? $join->attendances->where('meet_id', $meet->id)->first() : null;
                        $rowClass = $index % 2 == 0 ? 'bg-red-100' : 'bg-white';  // Alternates between red and white

                        // Set the attendance status color with gradient
                        $attendanceColor = '';
                        $gradientClass = 'text-white'; // Default text color

                        if ($attendance) {
                            switch (strtolower($attendance->statusAbsen)) {
                                case 'masuk':
                                    $attendanceColor = 'bg-gradient-to-r from-green-400 via-green-500 to-green-600'; // Gradient for 'Hadir' (green)
                                    $gradientClass = 'text-white'; // Text color for 'Hadir'
                                    break;
                                case 'absen':
                                    $attendanceColor = 'bg-gradient-to-r from-red-400 via-red-500 to-red-600'; // Gradient for 'Tidak Hadir' (red)
                                    $gradientClass = 'text-white'; // Text color for 'Tidak Hadir'
                                    break;
                                case 'izin':
                                    $attendanceColor = 'bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600'; // Gradient for 'Sakit' (yellow)
                                    $gradientClass = 'text-white'; // Text color for 'Sakit'
                                    break;
                                default:
                                    $attendanceColor = 'bg-gradient-to-r from-gray-400 via-gray-500 to-gray-600'; // Default gradient when status is undefined
                                    $gradientClass = 'text-white'; // Default text color when status is undefined
                                    break;
                            }
                        } else {
                            $attendanceColor = 'bg-gradient-to-r from-gray-400 via-gray-500 to-gray-600'; // Default color if attendance status is null
                            $gradientClass = 'text-gray-800'; // Default text color
                        }
                    @endphp
                    <tr class="{{ $rowClass }}">
                        <td class="border p-2 text-center text-gray-800">{{ $student->studentName }}</td>
                        <td class="border p-2 text-center {{ $attendanceColor }} {{ $gradientClass }}">
                            {{ $attendance ? ucfirst($attendance->statusAbsen) : 'N/A' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>

        <!-- Back Button -->
        <div class="fixed bottom-10 left-10 p-2 bg-transparent">
            <a href="{{ route('subject.details', ['id' => $meet->classes->subject->id]) }}" class="inline-block bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white px-6 py-3 rounded-full hover:bg-red-200 hover:text-red-800 hover:border hover:border-red-800 hover:scale-105 transition-all duration-300">
               < Back
            </a>
        </div>
    </div>
</x-layout>
