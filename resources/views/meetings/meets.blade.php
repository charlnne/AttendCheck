<x-layout>
    <div class="container mx-auto p-8">
        <h1 class="text-4xl font-bold mb-8 text-center text-gray-800">Meets for {{ $subject->subjectName }}</h1>
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($subject->classes->flatMap->meets as $meet)
                    <div 
                        class="border-2 border-red-500 w-full flex flex-col p-4 rounded-lg hover:bg-red-100 cursor-pointer h-48 items-center justify-center transition-all duration-300 hover:shadow-xl hover:border-4"
                        onclick="window.location.href='{{ route('meets.show', ['id' => $meet->id]) }}'"
                    >
                        <p class="text-gray-700 text-xl font-semibold text-center">Meet on {{ $meet->date }}</p>
                        <p class="text-gray-700 text-center">{{ $meet->topic }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout>