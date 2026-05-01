{{-- <x-layout>
    <div class="container bg-gradient-to-r from-red-50 via-white to-red-50 p-6 shadow-lg rounded-lg space-y-8">
        
        <!-- Header -->
        <div class="text-sm text-red-800 font-medium mb-6">
            Lecturer / <span class="font-bold">Lecturer List</span>
        </div>
        
        <h1 class="text-3xl font-bold mb-6 text-center text-red-800">Lecturer List 📑</h1>

        <!-- Table -->
        <table class="min-w-full table-auto border-collapse rounded-lg overflow-hidden shadow-md">
            <thead>
                <tr class="bg-red-800 text-white">
                    <th class="border border-red-50 p-3">#</th>
                    <th class="border border-red-50 p-3">Lecturer Name</th>
                    <th class="border border-red-50 p-3 w-56">More Action</th> <!-- Adjusted width -->
                </tr>
            </thead>
            <tbody>
                <!-- Dummy Data -->
                @foreach ([['id' => 1, 'name' => 'John Doe'], ['id' => 2, 'name' => 'Jane Smith'], ['id' => 3, 'name' => 'Michael Brown']] as $index => $lecturer)
                    <tr class="{{ $loop->odd ? 'bg-red-100' : 'bg-white' }} hover:bg-red-50 transition duration-300">
                        <td class="border border-red-50 p-3 text-center text-gray-800">{{ $index + 1 }}</td>
                        <td class="border border-red-50 p-3 text-gray-800">{{ $lecturer['name'] }}</td>
                        <td class="border border-red-50 p-3 text-center">
                            <div class="flex justify-center space-x-4">
                                <!-- Assign to Button -->
                                <a 
                                    href="{{ route('lecturer.assign', ['id' => $lecturer['id'], 'name' => $lecturer['name']]) }}" 
                                    class="px-5 py-2 bg-green-800 text-white rounded-full hover:text-green-800 hover:border-2 hover:border-green-800 hover:bg-green-100 hover:scale-105 transition-transform duration-300">
                                    Assign
                                </a>

                                <!-- Remove Lecturer Button -->
                                <form action="" method="POST" class="inline">
                                    @csrf
                                    <button 
                                        type="submit" 
                                        class="px-5 py-2 bg-red-800 text-white rounded-full hover:text-red-800 hover:border-2 hover:border-red-800 hover:bg-red-100 hover:scale-105 transition-transform duration-300">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Sticky Button at the Bottom -->
    <div class="fixed bottom-0 left-0 w-full p-4 bg-white shadow-lg">
        <button id="openModalButton" class="w-full px-6 py-3 text-xl font-bold rounded-lg bg-red-800 text-white hover:scale-95 transition-all duration-300">
            Add More Lecturer
        </button>
    </div>

    <!-- Modal for Adding Lecturer -->
    <div id="modal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center hidden">
        <div class="bg-white p-6 rounded-lg border-2 border-red-700 shadow-lg w-96">
            <h2 class="text-xl font-bold text-red-800 mb-4">Add New Lecturer</h2>

            <!-- Form inside the modal -->
            <form action="#" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="lecturerName" class="block text-gray-700 font-medium mb-2">Lecturer Name</label>
                    <input type="text" id="lecturerName" name="lecturerName" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
                </div>
                <div class="mb-4">
                    <label for="lecturerNumber" class="block text-gray-700 font-medium mb-2">Lecturer Number</label>
                    <input type="text" id="lecturerNumber" name="lecturerNumber" class="w-full p-3 border-2 border-red-600 rounded-lg" required>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" id="closeModalButton" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-red-800 text-white rounded-lg hover:bg-red-900">Submit</button>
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
    </script>
</x-layout> --}}
