@extends('layouts.app')

@section('content')
    <h2 class="text-2xl mb-6">Create music</h2>

    <form action="{{ route('music.store') }}" method="POST" class="max-w-xl">
        @csrf

        <div class="mb-4 flex items-center">
            <label class="w-24 text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" class="flex-1 border border-gray-300 rounded px-3 py-2 outline-none focus:border-blue-500" required>
        </div>

        <div class="mb-4 flex items-center">
            <label class="w-24 text-sm font-medium text-gray-700">Artist</label>
            <input type="text" name="artist" class="flex-1 border border-gray-300 rounded px-3 py-2 outline-none focus:border-blue-500" required>
        </div>

        <div class="mb-6 flex items-center">
            <label class="w-24 text-sm font-medium text-gray-700">Genre</label>
            <input type="text" name="genre" class="flex-1 border border-gray-300 rounded px-3 py-2 outline-none focus:border-blue-500" required>
        </div>

        <div class="flex items-center space-x-4 pl-24">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded text-sm hover:bg-gray-900 transition">
                Add Music
            </button>
            <a href="{{ route('music.index') }}" class="text-red-500 text-sm hover:underline">
                Cancel
            </a>
        </div>
    </form>
@endsection