<!-- layout.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- Attendify Layout Title --}}
    <title>{{ $layoutTitle ?? 'AttendCheck' }}</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white mt-16 font-mono">
    <div class="min-h-screen flex">

        

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col">

        <!-- Header -->
        <x-header></x-header>

        

        <!-- Content -->
        <main class="flex-1 p-2 bg-white rounded-lg shadow-sm mx-4 my-4">
                {{ $slot }}
        </main>

        <!-- Footer -->
        <x-footer></x-footer>


        </div>


    </div>

</body>

</html>
