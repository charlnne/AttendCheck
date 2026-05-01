<x-layout>
    <div class="bg-gradient-to-r from-red-50 via-white to-red-50 container mx-auto p-8">
        <div class="text-sm text-red-700 font-medium mb-6">
            Subject List / <span class="font-bold">{{ $subject->subjectName }}</span>
        </div>
        <h1 class="text-4xl font-bold mb-8 text-center text-gray-800">Subject: <span class="text-red-800">{{ $subject->subjectName }}</span></h1>
        <p class="text-xl text-gray-800 font-bold">Semester: <span class="font-normal">{{ $subject->semester }}</span></p>
        <p class="text-xl text-gray-800 font-bold">Class: <span class="font-normal">{{ $class->className }}</span></p>
        {{-- <p class="text-xl text-gray-800 font-bold">Lecturers:</p>
        <ul class="list-disc list-inside">
            @foreach($subject->dosens as $dosen)
                <li class="text-xl text-gray-800">{{ $dosen->dosenName }}</li>
            @endforeach
        </ul> --}}

        <h2 class="text-2xl text-gray-800 font-bold mt-8 mb-4">Meets</h2>
        <div class="bg-gray-100 p-6 rounded-lg shadow-lg">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($subject->classes->flatMap->meets as $meet)
                    <div 
                        class="border-2  shadow-xl bg-white border-gray-200 w-full flex flex-col p-4 rounded-lg hover:bg-red-100 cursor-pointer h-48 items-center justify-center hover:border-red-800 transition-all duration-300 hover:shadow-xl hover:scale-105"
                        onclick="window.location.href='{{ route('meets.show', ['id' => $meet->id]) }}'"
                    >
                        <p class=" text-xl font-semibold text-center text-red-800">Meet on <span class="font-bold text-red-800">{{ $meet->date }}</span></p>
                        <p class="text-gray-700 text-center">{{ $meet->topic }}</p>
                    </div>
                @endforeach
            </div>
        </div>
 <!-- Back Button -->
 <div class="fixed bottom-10 left-10 p-2 bg-transparent">
    <a href="{{ route('subject') }}" class="inline-block bg-gradient-to-r from-red-700 via-red-800 to-red-900 text-white px-6 py-3 rounded-full hover:bg-red-200 hover:text-red-800 hover:border hover:border-red-800 hover:scale-105 transition-all duration-300">
       < Back
    </a>
</div>

    </div>
</x-layout>