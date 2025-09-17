@extends('layout.app')

@section('title')
    Task List
@endsection

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4 text-center">Task List</h1>

        <div class="card shadow-lg rounded-3">
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Description</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            <tr>
                                <th scope="row" class="text-center">{{ $task->id }}</th>
                                <td scope="row" class="text-center">{{ $task->title }}</td>
                                <td scope="row" class="text-center">{{ $task->description }}</td>
                                <td class="text-center">

                                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-primary">
                                        Edit
                                    </a>

                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this task?');">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-end">
                    <a href="{{ route('tasks.create') }}" class="btn btn-success btn-block">Add New Task</a>
                </div>
            </div>
        </div>
    </div>
@endsection