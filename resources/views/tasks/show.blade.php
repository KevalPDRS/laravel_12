@extends('layouts.frontend')

@section('title', 'Show Task')

@section('head')
    <div class="row">
        <div class="col">
            <h2 class="mb-0">Show Task</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('tasks.index') }}" class="btn btn-danger float-end">Back</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered mb-0">
                <tr>
                    <th>Task Title</th>
                    <td>{{ $task->title }}</td>
                </tr>
                <tr>
                    <th>Notes</th>
                    <td>{{ $task->notes }}</td>
                </tr>
                <tr>
                    <th>Priority</th>
                    <td>{{ ucfirst($task->priority) }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ ucfirst($task->status) }}</td>
                </tr>
                <tr>
                    <th>Due Date</th>
                    <td>{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M, Y') : '-' }}</td>
                </tr>
            </table>
        </div>
    </div>
@endsection
