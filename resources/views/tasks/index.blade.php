@extends('layouts.frontend')

@section('title', 'All Tasks')

@section('head')
    <div class="row">
        <div class="col">
            <h2 class="mb-0">All Tasks</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('tasks.create') }}" class="btn btn-primary float-end">+ New Task</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <!-- Total Tasks -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $totalTasks ?? "N/A" }}</h3>
                    <p>Total Tasks</p>
                </div>
                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true">
                    <path d="M3 3h18v2H3V3zm0 6h18v2H3V9zm0 6h12v2H3v-2z"></path>
                </svg>
            </div>
        </div>

        <!-- Pending Tasks -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>{{ $pendingTasks ?? "N/A" }}</h3>
                    <p>Pending Tasks</p>
                </div>
                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true">
                    <path
                        d="M12 22c5.421 0 10-4.579 10-10S17.421 2 12 2 2 6.579 2 12s4.579 10 10 10zM11 7h2v6h-2V7zm0 8h2v2h-2v-2z">
                    </path>
                </svg>
            </div>
        </div>

        <!-- Completed Tasks -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $completedTasks ?? "N/A" }}</h3>
                    <p>Completed Tasks</p>
                </div>
                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true">
                    <path d="M20.285 6.709l-11.025 11.025-5.546-5.547 1.414-1.414 4.132 4.132 9.611-9.611z"></path>
                </svg>
            </div>
        </div>

        <!-- Overdue Tasks -->
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3>{{ $overdueTasks ?? "N/A" }}</h3>
                    <p>Overdue Tasks</p>
                </div>
                <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true">
                    <path d="M12 22c5.421 0 10-4.579 10-10S17.421 2 12 2 2 6.579 2 12s4.579 10 10 10zm1-11V7h-2v6h6v-2h-4z">
                    </path>
                </svg>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">Task List</h3>
            <form method="GET" action="{{ route('tasks.index') }}" class="float-end">
                <label for="per_page">Show</label>
                <select name="per_page" id="per_page" class="mx-1" onchange="this.form.submit()">
                    <option value="3"  {{ $perPage == 3 ? 'selected' : '' }}>3</option>
                    <option value="5"  {{ $perPage == 5 ? 'selected' : '' }}>5</option>
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                    <option value="15" {{ $perPage == 15 ? 'selected' : '' }}>15</option>
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                </select>
                entries
            </form>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="width: 1px;">No</th>
                        <th style="width: auto;">Title</th>
                        <th style="width: 1px;">Priority</th>
                        <th style="width: 1px;">Status</th>
                        <th style="width: 100px;">Due Date</th>
                        <th style="width: 200px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $index => $task)
                        <tr>
                            <td>{{ $tasks->firstItem() + $index }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ ucfirst($task->priority) }}</td>
                            <td>{{ ucfirst($task->status) }}</td>
                            <td>{{ $task->due_date ?? '-' }}</td>
                            <td>
                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-info">Show</a>
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this task?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No tasks found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer clearfix">
            {{ $tasks->links('pagination::bootstrap-5') }}
        </div>
    </div>


@endsection
