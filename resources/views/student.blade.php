<x-layout>
    <!-- Attendance Controls -->
    <div class="bg-gradient-to-r from-red-50 via-white to-red-50 p-4 shadow-md rounded-lg space-y-6">
        <!-- Header -->
        <div class="text-sm text-red-800 font-medium mb-6">
            <span class="font-bold">/ Student List</span>
        </div>

        <label class="block text-red-800 text-3xl text-center font-bold mb-4">Student Lists 👥</label>

        <!-- Student Card Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach ($students as $student)
                <!-- Student Card -->
                <div class="bg-white rounded-xl shadow-lg p-6 text-center transform hover:scale-105 transition duration-300 relative">
                   
                    <!-- Profile Picture -->
                    <div class="w-24 h-24 mx-auto rounded-full overflow-hidden border-2 border-red-800">
                        <img src="{{ $student->profilePicture }}" alt="" class="">
                    </div>

                    <!-- Name and Role -->
                    <h2 class="text-lg font-bold text-gray-800 mt-4">{{ $student->studentName }}</h2>
                    <p class="text-red-800 font-medium">Student</p>

                    <!-- More Actions Button -->
                    <button
                        class="mt-4 px-6 py-2 bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white rounded-lg hover:scale-105 transition duration-300"
                        onclick="toggleOptions('options-{{ $student->id }}')">
                        More Actions
                    </button>

                    <!-- Dropdown options -->
                    <div id="options-{{ $student->id }}"
                        class="hidden absolute top-12 right-2 bg-white border border-red-800 rounded shadow-md z-10">
                        <ul class="py-2 text-sm text-gray-700">
                            <li>
                                <!-- Student Detail -->
                                <a href="{{ route('student.detail', ['id' => $student->id]) }}"
                                    class="block px-4 py-2 hover:bg-gray-100 text-red-800">
                                    Student Detail
                                </a>

                                <!-- Assign Student -->
                                <a href="{{ route('student.assign', ['id' => $student->id]) }}"
                                    class="block px-4 py-2 hover:bg-gray-100 text-red-800">
                                    Assign Student
                                </a>

                                <!-- Remove Student -->
                                <form action="{{ route('student.destroy', ['id' => $student->id]) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to remove this student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-100 text-red-800 rounded-lg">
                                        Remove Student
                                    </button>
                                </form>

                                <!-- Edit Student Name -->
                                <button onclick="openEditModal('{{ $student->id }}', '{{ $student->studentName }}')" class="block w-full text-left px-4 py-2 hover:bg-gray-100 text-red-800 rounded-lg">
                                    Edit Student Name
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Sticky Button at the Bottom -->
    <div class="fixed bottom-0 left-0 w-full p-4 bg-white shadow-lg">
        <button id="openModalButton" class="w-full px-6 py-3 text-xl font-bold rounded-lg bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white hover:scale-95 transition-all duration-300">
            Add More Student
        </button>
    </div>

    <!-- Modal for Adding Student -->
    <div id="modal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center hidden">
        <div class="bg-white p-6 rounded-lg border-2 border-red-700 shadow-lg w-96">
            <h2 class="text-xl font-bold text-red-800 mb-4">Add New Student</h2>

            <!-- Form inside the modal -->
            <form action="{{ route('student.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="studentName" class="block text-gray-700 font-medium mb-2">Student Name</label>
                    <input type="text" id="studentName" name="studentName" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" id="closeModalButton" class="px-4 py-2 bg-gradient-to-r from-gray-500 via-gray-600 to-gray-700 text-white rounded-lg hover:bg-gray-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white rounded-lg hover:bg-red-900">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for Editing Student -->
    <div id="editModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center hidden">
        <div class="bg-white p-6 rounded-lg border-2 border-red-700 shadow-lg w-96">
            <h2 class="text-xl font-bold text-red-800 mb-4">Edit Student Name</h2>

            <!-- Form inside the modal -->
            <form id="editStudentForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="editStudentName" class="block text-gray-700 font-medium mb-2">Student Name</label>
                    <input type="text" id="editStudentName" name="studentName" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
                </div>
                <div class="flex justify-end space-x-4">
                    <button type="button" id="closeEditModalButton" class="px-4 py-2 bg-gradient-to-r from-gray-500 via-gray-600 to-gray-700 text-white rounded-lg hover:bg-gray-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-red-600 via-red-700 to-red-800 text-white rounded-lg hover:bg-red-900">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal Open/Close Logic
        document.getElementById('openModalButton').addEventListener('click', function() {
            document.getElementById('modal').classList.remove('hidden');
        });

        document.getElementById('closeModalButton').addEventListener('click', function() {
            document.getElementById('modal').classList.add('hidden');
        });

        document.getElementById('closeEditModalButton').addEventListener('click', function() {
            document.getElementById('editModal').classList.add('hidden');
        });

        // Dropdown Toggle Logic
        function toggleOptions(id) {
            const optionsMenu = document.getElementById(id);
            if (optionsMenu) {
                optionsMenu.classList.toggle('hidden');
            }
        }

        // Open Edit Modal
        function openEditModal(studentId, studentName) {
            document.getElementById('editStudentForm').action = `/students/${studentId}`;
            document.getElementById('editStudentName').value = studentName;
            document.getElementById('editModal').classList.remove('hidden');
        }
    </script>

</x-layout>
