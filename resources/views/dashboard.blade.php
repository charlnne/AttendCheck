<x-layout>
    <div class="bg-gradient-to-r from-red-50 via-white to-red-50 min-h-screen p-6">
        <!-- Header -->
        <div class="text-sm text-red-800 font-medium mb-6">
            / <span class="font-bold">Dashboard</span>
        </div>

        <!-- Real-Time Clock -->
        <div class="bg-gradient-to-b from-blue-200 via-blue-300 to-blue-400 p-4 rounded-lg shadow-xl text-center mb-8 transform hover:scale-105 transition-all max-w-xs mx-auto">
            <p class="text-gray-700 font-medium text-lg">Real-Time Clock</p>
            <p id="clock" class="text-3xl font-bold text-white mt-2">Loading...</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <!-- Present -->
<div class="bg-white p-6 rounded-lg shadow-xl hover:shadow-2xl transition-shadow duration-300 text-center transform hover:scale-105">
    <p class="text-gray-500 font-medium">Present | Today</p>
    <p class="text-4xl font-bold text-red-800">{{ $attendanceToday->present_count ?? 0 }}</p>
    <p class="text-green-600 text-sm font-medium">{{ $percentagePresentIncrease }}% increase</p>
</div>

<!-- Absent -->
<div class="bg-white p-6 rounded-lg shadow-xl hover:shadow-2xl transition-shadow duration-300 text-center transform hover:scale-105">
    <p class="text-gray-500 font-medium">Absent | Today</p>
    <p class="text-4xl font-bold text-red-800">{{ $attendanceToday->absent_count ?? 0 }}</p>
    <p class="text-green-600 text-sm font-medium">{{ $percentageAbsentIncrease }}% increase</p>
</div>

<!-- Permission -->
<div class="bg-white p-6 rounded-lg shadow-xl hover:shadow-2xl transition-shadow duration-300 text-center transform hover:scale-105">
    <p class="text-gray-500 font-medium">Permission | Today</p>
    <p class="text-4xl font-bold text-red-800">{{ $attendanceToday->permission_count ?? 0 }}</p>
    <p class="text-green-600 text-sm font-medium">{{ $percentagePermissionIncrease }}% increase</p>
</div>

<!-- Attendance This Month -->
<div class="bg-white p-6 rounded-lg shadow-xl hover:shadow-2xl transition-shadow duration-300 text-center transform hover:scale-105">
    <p class="text-gray-500 font-medium">Attendance | This Month</p>
    <p class="text-4xl font-bold text-red-800">{{ $monthlyAttendance }}</p>
    <p class="text-green-600 text-sm font-medium">12% increase</p>
</div>

        </div>

        <!-- Summary Card -->
<div class="bg-white p-6 rounded-lg shadow-xl max-w-4xl mx-auto text-center transform hover:scale-105 transition-all">
    <p class="text-gray-500 font-medium mb-6">Report / Today</p>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Attendance -->
        <div class="flex flex-col items-center bg-gradient-to-b from-green-100 via-green-200 to-green-300 rounded-lg p-6 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
            <p class="text-3xl font-bold text-green-700 mb-2">{{ $attendanceToday->present_count ?? 0 }}</p>
            <p class="text-sm font-medium text-gray-600 flex items-center">
                <span class="material-icons text-green-500 mr-1">groups</span>
                Attendance
            </p>
        </div>
        <!-- Permission -->
        <div class="flex flex-col items-center bg-gradient-to-b from-yellow-100 via-yellow-200 to-yellow-300 rounded-lg p-6 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
            <p class="text-3xl font-bold text-yellow-700 mb-2">{{ $attendanceToday->permission_count ?? 0 }}</p>
            <p class="text-sm font-medium text-gray-600 flex items-center">
                <span class="material-icons text-yellow-500 mr-1">timer</span>
                Permission
            </p>
        </div>
        <!-- Absent -->
        <div class="flex flex-col items-center bg-gradient-to-b from-red-100 via-red-200 to-red-300 rounded-lg p-6 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
            <p class="text-3xl font-bold text-red-700 mb-2">{{ $attendanceToday->absent_count ?? 0 }}</p>
            <p class="text-sm font-medium text-gray-600 flex items-center">
                <span class="material-icons text-red-500 mr-1">person_off</span>
                Absent
            </p>
        </div>
    </div>
</div>

        
    </div>

     <!-- Link Material Icons -->
     <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const timeString = `${hours}:${minutes}:${seconds}`;
            document.getElementById('clock').textContent = timeString;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</x-layout>
