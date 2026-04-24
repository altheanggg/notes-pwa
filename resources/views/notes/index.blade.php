@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4 text-maroon-800">Notes App</h1>

    <div class="flex justify-end mb-3">
        <a href="{{ route('notes.showNote') }}" class="bg-maroon-800 hover:bg-maroon-900 text-white px-4 py-2 rounded transition-colors">
            Home
        </a>
    </div>

    <form method="POST" action="/notes" class="mb-4 space-y-2">
        @csrf
        <input name="title" placeholder="Title"
            class="w-full border border-gray-300 p-2 rounded focus:border-maroon-700 focus:ring-1 focus:ring-maroon-700">
        <textarea name="content" placeholder="Content"
            class="w-full border border-gray-300 p-2 rounded focus:border-maroon-700 focus:ring-1 focus:ring-maroon-700"></textarea>
        <button class="bg-maroon-800 hover:bg-maroon-900 text-white px-4 py-2 rounded transition-colors">
            Add Note
        </button>
    </form>

    @foreach($notes as $note)
        <div class="bg-white p-3 rounded shadow mb-2 border border-yellow-200">
            <h2 class="font-bold text-maroon-800">{{ $note->title }}</h2>
            <p class="text-gray-700">{{ $note->content }}</p>

            <form method="POST" action="/notes/{{ $note->id }}">
                @csrf
                @method('DELETE')
                <button class="bg-maroon-800 hover:bg-maroon-900 text-white px-4 py-2 rounded transition-colors">
                    Delete
                </button>
            </form>
        </div>
    @endforeach
</div>
@endsection

