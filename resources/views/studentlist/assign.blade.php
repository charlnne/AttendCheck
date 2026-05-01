<x-layout>
    <div class="bg-red-50 min-h-screen p-6">
        <!-- Header -->
        <div class="text-sm text-red-800 font-medium mb-6">
            Student List / <span class="font-bold">{{ $student->studentName }}'s</span> <span class="font-bold">Assign</span>
        </div>
        <h1 class="text-3xl font-bold mb-8 text-center text-red-800">Assign Student</h1>

        <!-- Flash Message -->
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Input Form -->
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <form action="{{ route('student.assign', $student->id) }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Assign Subject -->
                    <div>
                        <label for="subject" class="block text-gray-700 font-medium mb-2">Select Subject</label>
                        <select id="subject" name="subject_id" class="w-full p-3 border rounded-lg mb-4" onchange="updateClasses()">
                            <option value="">Select a subject</option>
                            @foreach ($allSubjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->subjectName }}</option>
                            @endforeach
                        </select>
                    </div>
            
                    <!-- Assign Class -->
                    <div>
                        <label for="class" class="block text-gray-700 font-medium mb-2">Select Class</label>
                        <select id="class" name="class" class="w-full p-3 border rounded-lg mb-4">
                            <option value="">Select a class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->className }}" data-subject="{{ $class->subject_id }}">Class {{ $class->className }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="mt-4 bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white font-bold px-6 py-2 text-sm rounded-lg hover:shadow-xl hover:scale-105 duration-300 transition-all w-full">
                    Assign Student
                </button>
            </form>
        </div>
        <!-- Back Button -->
        <div class="fixed bottom-10 left-10 p-2 bg-transparent">
            <a href="{{ route('student') }}" class="inline-block bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white px-6 py-3 rounded-full hover:bg-red-200 hover:text-red-800 hover:border hover:border-red-800 hover:scale-105 transition-all duration-300">
               < Back
            </a>
        </div>
    </div>

    <script>
        function updateClasses() {
            const subjectId = document.getElementById('subject').value;
            const classSelect = document.getElementById('class');
            const options = classSelect.querySelectorAll('option');

            options.forEach(option => {
                if (option.getAttribute('data-subject') === subjectId || option.value === '') {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            });

            classSelect.value = '';
        }
    </script>
</x-layout>