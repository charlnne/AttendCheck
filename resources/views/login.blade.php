<!-- login.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

  {{-- Attendify Layout Title --}}
  <title>{{ $layoutTitle ?? 'Attendcheck' }}</title>
  @vite('resources/css/app.css')
  <script src="https://cdn.tailwindcss.com"></script>
</head>
 <div class="flex flex-col md:flex-row justify-between items-center h-screen px-6 md:px-20">
  <!-- Left Section -->
  <div class="max-w-lg mb-8 md:mb-0 md:ml-20 text-center md:text-left">
      <h1 class="text-5xl font-bold">Attendance <span class="text-red-500">for your student</span></h1>
      <p class="mt-6 text-gray-600 text-lg leading-relaxed">
        
"Track and manage student attendance effortlessly with our reliable solutions. Stay organized and ensure accurate records while fostering accountability and engagement among your students. Simplify your attendance process today!"
      </p>
  </div>

  <!-- Right Section -->
  <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-sm mx-auto md:mr-24">
      <h2 class="text-2xl font-semibold mb-6">Login</h2>
  
      <!-- Flash Message -->
      @if(session('error'))
          <div class="mb-4 p-4 text-red-800 bg-red-100 border border-red-300 rounded-lg">
              {{ session('error') }}
          </div>
      @endif
        
      <!-- Login Form -->
      <form action="/login" method="POST">
          @csrf
          <input type="text" class="block w-full px-4 py-2 border rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-red-500" 
                 name="username" placeholder="Username" required>
          <input type="password" class="block w-full px-4 py-2 border rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-red-500" 
                 name="password" placeholder="Password" required>
          <button type="submit" class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600">Login</button>
      </form>
  </div>
</div>
        
            <div class="mt-6 text-center text-sm">
                Don’t have an account? <a href="/register" class="text-red-500 hover:underline">Register here</a>
            </div>
        
        