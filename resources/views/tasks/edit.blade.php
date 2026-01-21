<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Task</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="w-full max-w-md bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-center">Edit Task</h1>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-1">Title</label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $task->title) }}"
                   class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                   required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Description</label>
            <textarea name="description"
                      class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">{{ old('description', $task->description) }}</textarea>
        </div>

        <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
            Update Task
        </button>
    </form>

    <a href="{{ route('tasks.index') }}"
       class="block mt-4 text-center text-blue-600 hover:underline">
        Back to Task List
    </a>
</div>

</body>
</html>
