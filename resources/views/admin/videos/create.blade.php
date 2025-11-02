@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-semibold mb-6">Add New Video</h2>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.videos.store') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block mb-1 font-medium">Title</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="w-full px-4 py-2 border rounded focus:ring focus:ring-blue-200"
                   required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Description</label>
            <textarea name="description"
                      class="w-full px-4 py-2 border rounded focus:ring focus:ring-blue-200"
                      rows="4">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block mb-1 font-medium">Video URL</label>
            <input type="text" name="video_url" value="{{ old('video_url') }}"
                   class="w-full px-4 py-2 border rounded focus:ring focus:ring-blue-200"
                   placeholder="https://youtube.com/..."
                   required>
        </div>

        <div class="flex gap-3 pt-2">
            <button class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Save
            </button>
            <a href="{{ route('admin.videos.index') }}"
               class="bg-gray-500 text-white px-5 py-2 rounded hover:bg-gray-600">
               Cancel
            </a>
        </div>
    </form>
</div>
@endsection
