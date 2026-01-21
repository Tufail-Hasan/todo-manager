<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task List</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen p-6">

<div class="max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6 bg-white p-4 rounded-lg shadow">
        <h1 class="text-3xl font-bold text-gray-800">
            Task List
        </h1>

        <!-- ADD TASK BUTTON (FIXED VISIBILITY) -->
        <a href="{{ route('tasks.create') }}"
           class="inline-block px-5 py-2
                  bg-blue-600 text-white font-semibold
                  rounded-lg shadow
                  hover:bg-blue-700 hover:shadow-md
                  transition">
            Add Task
        </a>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if (session('success'))
        <div class="mb-4 bg-green-100 border border-green-300 text-green-700 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- TASK LIST -->
    @if ($tasks->count())
        <div class="grid gap-4">
            @foreach ($tasks as $task)
                <div class="bg-white border rounded-lg p-4 shadow-sm
                    {{ $task->is_completed ? 'border-green-300 bg-green-50' : 'border-gray-200' }}">

                    <!-- TITLE + STATUS -->
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">
                                {{ $task->title }}
                            </h2>
                            <p class="text-gray-600 mt-1">
                                {{ $task->description ?? 'No description' }}
                            </p>
                        </div>

                        <span class="px-3 py-1 text-sm font-medium rounded-full
                            {{ $task->is_completed
                                ? 'bg-green-100 text-green-700'
                                : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $task->is_completed ? 'Completed' : 'Pending' }}
                        </span>
                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class="mt-4 flex flex-wrap gap-2">

                        <!-- COMPLETE -->
                        @if (! $task->is_completed)
                            <form action="{{ route('tasks.complete', $task) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button
                                    class="px-4 py-1.5 text-sm font-semibold
                                           text-green-700 bg-green-100
                                           border border-green-300
                                           rounded
                                           hover:bg-green-200
                                           transition">
                                    Complete
                                </button>
                            </form>
                        @endif

                        <!-- EDIT -->
                        <a href="{{ route('tasks.edit', $task) }}"
                           class="px-4 py-1.5 text-sm font-semibold
                                  text-blue-700 bg-blue-100
                                  border border-blue-300
                                  rounded
                                  hover:bg-blue-200
                                  transition">
                            Edit
                        </a>

                        <!-- DELETE -->
                        <form action="{{ route('tasks.destroy', $task) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button
                                class="px-4 py-1.5 text-sm font-semibold
                                       text-red-700 bg-red-100
                                       border border-red-300
                                       rounded
                                       hover:bg-red-200
                                       transition">
                                Delete
                            </button>
                        </form>

                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center text-gray-500 mt-10">
            No tasks found.
        </p>
    @endif

</div>

</body>
</html>
