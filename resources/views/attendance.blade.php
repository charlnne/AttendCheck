<x-layout>
    <div class="bg-gradient-to-r from-red-50 via-white to-red-50 min-h-screen p-6 pb-24">
        <!-- Header -->
        <div class="text-sm text-red-800 font-medium mb-6">Attendance / <span class="font-bold">Attendance Sheet</span></div>

        <!-- Input Form -->
        <div class="bg-white p-6 rounded-lg shadow-xl mb-6">
            <form id="attendanceForm" action="{{ route('attendanceForm') }}" method="GET">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Assign Subject -->
                    <div>
                        <label for="subject" class="block text-gray-700 font-medium mb-2">Select Subject</label>
                        <select id="subject" name="subject_id" class="w-full p-3 border rounded-lg focus:ring focus:ring-red-300" onchange="this.form.submit()">
                            <option value="">Select a subject</option>
                            @foreach ($allSubjects as $subject)
                                <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->subjectName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Assign Class -->
                    <div>
                        <label for="class" class="block text-gray-700 font-medium mb-2">Select Class</label>
                        <select id="class" name="class" class="w-full p-3 border rounded-lg focus:ring focus:ring-red-300" onchange="this.form.submit()">
                            <option value="">Select a class</option>
                            @foreach ($classes as $class)
                                @if ($class->subject_id == request('subject_id'))
                                    <option value="{{ $class->className }}" {{ request('class') == $class->className ? 'selected' : '' }}>
                                        Class {{ $class->className }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="date" class="block text-gray-700 font-medium mb-2">Date</label>
                        <input type="date" id="date" name="date" class="w-full p-3 border rounded-lg focus:ring focus:ring-red-300" value="{{ request('date') }}" required>
                    </div>
                    
                    <!-- Topic -->
                    <div>
                        <label for="topic" class="block text-gray-700 font-medium mb-2">Topic</label>
                        <input type="text" id="topic" name="topic" class="w-full p-3 border rounded-lg focus:ring focus:ring-red-300" value="{{ request('topic') }}" required>
                    </div>
                </div>

                <button type="submit" class="mt-4 bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white px-4 py-2 rounded-lg hover:scale-105 duration-300 hover:bg-red-900 transition">
                    Generate Sheet
                </button>
                <p class="mt-2 text-sm text-red-600 font-medium">
                    ⬆️ Make sure to click this button first before you Submit the Attendance
                </p>
            </form>
        </div>

        <!-- Attendance Sheet -->
        @if(isset($students))
        <div id="attendanceSheet" class="bg-white p-6 rounded-lg shadow-xl">
            <h3 class="text-lg font-bold text-gray-700 mb-4">Subject: <span class="text-red-800">{{ $subjectName }}</span>'s Attendance Sheet</h3>
            <form action="{{ route('submitAttendance') }}" method="POST">
                @csrf
                <input type="hidden" name="subject_id" value="{{ $subjectId }}">
                <input type="hidden" name="class" value="{{ $className }}">
                <input type="hidden" name="date" value="{{ $date }}">
                <input type="hidden" name="topic" value="{{ $topic }}">
                <table class="w-full border-collapse border border-gray-200">
                    <thead>
                        <tr class="bg-red-100 text-left">
                            <th class="border p-3">#</th>
                            <th class="border p-3">Student Name</th>
                            <th class="border p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $index => $student)
                        <tr class="border-t hover:bg-gray-50 transition">
                            <td class="p-3 border">{{ $index + 1 }}</td>
                            <td class="p-3 border">{{ $student->studentName }}</td>
                            <td class="p-3 border">
                                <select class="p-2 border rounded focus:ring focus:ring-red-300 status-select" name="status[{{ $student->id }}]" onchange="updateStatusColor(this)">
                                    <option value="Masuk" class="text-green-600" {{ request('status.'.$student->id) == 'Masuk' ? 'selected' : '' }}>Masuk</option>
                                    <option value="Izin" class="text-yellow-600" {{ request('status.'.$student->id) == 'Izin' ? 'selected' : '' }}>Izin</option>
                                    <option value="Absen" class="text-red-600" {{ request('status.'.$student->id) == 'Absen' ? 'selected' : '' }}>Absen</option>
                                </select>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <!-- Sticky Submit Button -->
                <div class="fixed bottom-0 left-0 w-full p-4 bg-white shadow-lg">
                    <button type="submit" class="w-full px-6 py-3 text-xl font-bold rounded-lg bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white hover:scale-95 transition-all duration-300">
                        Submit Attendance
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>

    <!-- JavaScript -->
    <script>
        // Update select background color based on value
        function updateStatusColor(select) {
            const colors = {
                Masuk: { bg: 'linear-gradient(to right, #D1FAE5, #A7F3D0)', text: '#065F46' },
                Izin: { bg: 'linear-gradient(to right, #FEF3C7, #FDE68A)', text: '#92400E' },
                Absen: { bg: 'linear-gradient(to right, #FECACA, #FCA5A5)', text: '#7F1D1D' },
            };

            const { bg, text } = colors[select.value] || { bg: '', text: '' };
            select.style.background = bg; // Set gradient background
            select.style.color = text; // Set text color
        }

        // Initialize colors for all selects on load
        document.querySelectorAll('.status-select').forEach(select => {
            updateStatusColor(select);
        });
    </script>
</x-layout>
