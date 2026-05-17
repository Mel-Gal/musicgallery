@extends('layouts.app')

@section('content')
    
    @if ($message = Session::get('success'))
        <div class="bg-[#e6f4ea] text-[#1e4620] px-4 py-3 rounded mb-6 text-sm font-medium">
            {{ $message }}
        </div>
    @endif

    <h2 class="text-2xl font-bold mb-4">Music</h2>
    
    <div class="mb-8">
        <a href="{{ route('music.create') }}" class="border border-gray-300 px-4 py-2 rounded text-sm hover:bg-gray-50 transition">
            Create music
        </a>
    </div>

    <div class="space-y-6">
        @foreach ($musics as $music)
            <div class="flex justify-between items-start border-b border-gray-100 pb-4">
                <div>
                    <h3 class="text-lg font-medium">{{ $music->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $music->artist }}</p>
                    <p class="text-sm text-gray-500">{{ $music->genre }}</p>
                </div>

                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.away="open = false" class="border border-gray-300 px-3 py-1.5 rounded text-sm flex items-center shadow-sm hover:bg-gray-50">
                        Actions 
                        <svg class="w-4 h-4 ml-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    
                    <div x-show="open" class="absolute right-0 mt-1 w-24 bg-white border border-gray-200 rounded shadow-lg z-10" style="display: none;">
                        <a href="{{ route('music.edit', $music->id) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit</a>
                        <form action="{{ route('music.destroy', $music->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection