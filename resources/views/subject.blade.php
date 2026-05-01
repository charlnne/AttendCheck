<!-- filepath: /c:/Visual Programming/alp_webdev/resources/views/subject.blade.php -->
<x-layout>       

    <!-- Attendance Controls -->
    <div class="bg-gradient-to-r from-red-50 via-white to-red-50 p-4 shadow-md rounded-lg space-y-4">
        <!-- Header -->
        <div class="text-sm text-red-800 font-medium mb-6">
            <span class="font-bold">/ Subject List</span>
        </div>
        <label class="block text-red-800 text-3xl text-center font-bold mb-4">Subject Lists📚</label>
        
    <!-- Subject Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @foreach($subjects as $subject)
        <!-- Subject Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 text-center transform hover:scale-105 transition duration-300 relative">
            <!-- Subject Name -->
            <h2 class="text-lg font-bold text-gray-800">{{ $subject->subjectName }}</h2>
            
            <!-- Classes -->
            <p class="text-red-800 font-medium">
                @foreach($subject->classes as $class)
                    Class: {{ $class->className }}<br>
                @endforeach
            </p>

            <!-- More Actions Button -->
            <button
                class="mt-4 px-6 py-2 bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white rounded-lg hover:scale-105 transition duration-300"
                onclick="toggleOptions('options-{{ $subject->id }}')">
                More Actions
            </button>

            <!-- Dropdown Options -->
            <div id="options-{{ $subject->id }}"
                class="hidden absolute top-12 right-1 bg-white border border-red-800 rounded shadow-md z-10">
                <ul class="py-2 text-sm text-gray-700">
                    <li>
                        <!-- Subject Detail -->
                        <a href="{{ route('subject.details', ['id' => $subject->id]) }}"
                            class="block px-4 py-2 hover:bg-gray-100 text-red-800">
                            Subject Detail
                        </a>

                        <!-- Update Subject -->
                        <button onclick="openUpdateModal('{{ $subject->id }}', '{{ $subject->subjectName }}', {{ $subject->semester }}, '{{ $class->className }}', '{{ $subject->firstDay }}', '{{ $subject->firstStartTime }}', '{{ $subject->firstEndTime }}', '{{ $subject->secondDay }}', '{{ $subject->secondStartTime }}', '{{ $subject->secondEndTime }}')" class="block w-full text-left px-4 py-2 hover:bg-gray-100 text-red-800 rounded-lg">
                            Update Subject
                        </button>

                           <!-- Delete Subject -->
                           <form action="{{ route('subject.destroy', ['id' => $subject->id]) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this subject?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-100 text-red-800 rounded-lg">
                                Delete Subject
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    @endforeach
</div>

<script>
    function toggleOptions(id) {
        const options = document.getElementById(id);
        options.classList.toggle('hidden');
    }
</script>



<!-- Sticky Button at the Bottom -->
<div class="fixed bottom-0 left-0 w-full p-4 bg-white shadow-lg">
    <!-- Add More Subject Button -->
    <button onclick="openModal()" class="w-full px-6 py-3 text-xl font-bold rounded-lg bg-red-800 text-white hover:scale-95 transition-all duration-300">
        Add More Subject
    </button>
</div>

<!-- Modal for Adding Subject -->
<div id="modal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center hidden">
    <div class="bg-white p-6 rounded-lg border-2 border-red-700 shadow-lg w-96 max-h-[80vh] overflow-y-auto">
        <h2 class="text-xl font-bold text-red-800 mb-4">Add New Subject</h2>
        <form action="{{ route('subject.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="subjectName" class="block text-gray-700 font-medium mb-2">Subject Name</label>
                <input type="text" id="subjectName" name="subjectName" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="semester" class="block text-gray-700 font-medium mb-2">Semester</label>
                <input type="number" id="semester" name="semester" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="class" class="block text-gray-700 font-medium mb-2">Class</label>
                <select id="class" name="class" class="w-full p-3 border-2 border-red-600 rounded-lg">
                    @foreach(range('A', 'Z') as $class)
                        <option value="{{ $class }}">Class {{ $class }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="firstDay" class="block text-gray-700 font-medium mb-2">First Schedule - Day</label>
                <select id="firstDay" name="firstDay" class="w-full p-3 border-2 border-red-600 rounded-lg">
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="firstStartTime" class="block text-gray-700 font-medium mb-2">First Schedule - Start Time</label>
                <input type="time" id="firstStartTime" name="firstStartTime" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="firstEndTime" class="block text-gray-700 font-medium mb-2">First Schedule - End Time</label>
                <input type="time" id="firstEndTime" name="firstEndTime" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="secondDay" class="block text-gray-700 font-medium mb-2">Second Schedule - Day</label>
                <select id="secondDay" name="secondDay" class="w-full p-3 border-2 border-red-600 rounded-lg">
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="secondStartTime" class="block text-gray-700 font-medium mb-2">Second Schedule - Start Time</label>
                <input type="time" id="secondStartTime" name="secondStartTime" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="secondEndTime" class="block text-gray-700 font-medium mb-2">Second Schedule - End Time</label>
                <input type="time" id="secondEndTime" name="secondEndTime" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <button type="submit" class="mt-4 bg-red-800 text-white px-6 py-2 text-sm rounded-lg hover:shadow-xl hover:scale-105 duration-300 transition-all w-full">
                Add Subject
            </button>
        </form>
        <button onclick="closeModal()" class="mt-4 bg-gray-500 text-white px-6 py-2 text-sm rounded-lg hover:shadow-xl hover:scale-105 duration-300 transition-all w-full">
            Cancel
        </button>
    </div>
</div>

<!-- Modal for Updating Subject -->
<div id="updateModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center hidden">
    <div class="bg-white p-6 rounded-lg border-2 border-red-700 shadow-lg w-96 max-h-[80vh] overflow-y-auto">
        <h2 class="text-xl font-bold text-red-800 mb-4">Update Subject</h2>
        <form id="updateForm" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="updateSubjectName" class="block text-gray-700 font-medium mb-2">Subject Name</label>
                <input type="text" id="updateSubjectName" name="subjectName" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="updateSemester" class="block text-gray-700 font-medium mb-2">Semester</label>
                <input type="number" id="updateSemester" name="semester" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="updateClass" class="block text-gray-700 font-medium mb-2">Class</label>
                <select id="updateClass" name="class" class="w-full p-3 border-2 border-red-600 rounded-lg">
                    @foreach(range('A', 'Z') as $class)
                        <option value="{{ $class }}">Class {{ $class }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="updateFirstDay" class="block text-gray-700 font-medium mb-2">First Schedule - Day</label>
                <select id="updateFirstDay" name="firstDay" class="w-full p-3 border-2 border-red-600 rounded-lg">
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="updateFirstStartTime" class="block text-gray-700 font-medium mb-2">First Schedule - Start Time</label>
                <input type="time" id="updateFirstStartTime" name="firstStartTime" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="updateFirstEndTime" class="block text-gray-700 font-medium mb-2">First Schedule - End Time</label>
                <input type="time" id="updateFirstEndTime" name="firstEndTime" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="updateSecondDay" class="block text-gray-700 font-medium mb-2">Second Schedule - Day</label>
                <select id="updateSecondDay" name="secondDay" class="w-full p-3 border-2 border-blue-red rounded-lg">
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="updateSecondStartTime" class="block text-gray-700 font-medium mb-2">Second Schedule - Start Time</label>
                <input type="time" id="updateSecondStartTime" name="secondStartTime" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <div class="mb-4">
                <label for="updateSecondEndTime" class="block text-gray-700 font-medium mb-2">Second Schedule - End Time</label>
                <input type="time" id="updateSecondEndTime" name="secondEndTime" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
            </div>
            <button type="submit" class="mt-4 bg-red-800 text-white px-6 py-2 text-sm rounded-lg hover:shadow-xl hover:scale-105 duration-300 transition-all w-full">
                Update Subject
            </button>
        </form>
        <button onclick="closeUpdateModal()" class="mt-4 bg-gray-500 text-white px-6 py-2 text-sm rounded-lg hover:shadow-xl hover:scale-105 duration-300 transition-all w-full">
            Cancel
        </button>
    </div>
</div>

    <script>
        // Open Modal
        function openModal() {
            document.getElementById('modal').classList.remove('hidden');
        }

        // Close Modal
        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
        }

        // Open Update Modal
        function openUpdateModal(subjectId, subjectName, semester, className, firstDay, firstStartTime, firstEndTime, secondDay, secondStartTime, secondEndTime) {
            const updateForm = document.getElementById('updateForm');
            updateForm.action = `/subject/${subjectId}`;
            document.getElementById('updateSubjectName').value = subjectName;
            document.getElementById('updateSemester').value = semester;
            document.getElementById('updateClass').value = className;
            document.getElementById('updateFirstDay').value = firstDay;
            document.getElementById('updateFirstStartTime').value = firstStartTime;
            document.getElementById('updateFirstEndTime').value = firstEndTime;
            document.getElementById('updateSecondDay').value = secondDay;
            document.getElementById('updateSecondStartTime').value = secondStartTime;
            document.getElementById('updateSecondEndTime').value = secondEndTime;
            document.getElementById('updateModal').classList.remove('hidden');
        }

        // Close Update Modal
        function closeUpdateModal() {
            document.getElementById('updateModal').classList.add('hidden');
        }
    </script>
</x-layout>