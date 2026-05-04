@extends('layouts.app')
@section('title', 'My Tasks')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">My Tasks</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>New Task
    </a>
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card border-primary p-3 text-center">
            <h3 class="fw-bold text-primary">{{ $stats['total'] }}</h3>
            <small class="text-muted">Total Tasks</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card border-warning p-3 text-center">
            <h3 class="fw-bold text-warning">{{ $stats['pending'] }}</h3>
            <small class="text-muted">Pending</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card border-info p-3 text-center">
            <h3 class="fw-bold text-info">{{ $stats['in_progress'] }}</h3>
            <small class="text-muted">In Progress</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card border-success p-3 text-center">
            <h3 class="fw-bold text-success">{{ $stats['completed'] }}</h3>
            <small class="text-muted">Completed</small>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<div class="card mb-4 p-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-bold">Filter by Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                <option value="pending" {{ request('status')=='pending' ? 'selected':'' }}>Pending</option>
                <option value="in_progress" {{ request('status')=='in_progress' ? 'selected':'' }}>In Progress</option>
                <option value="completed" {{ request('status')=='completed' ? 'selected':'' }}>Completed</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Filter by Priority</label>
            <select name="priority" class="form-select form-select-sm">
                <option value="">All Priority</option>
                <option value="high" {{ request('priority')=='high' ? 'selected':'' }}>High</option>
                <option value="medium" {{ request('priority')=='medium' ? 'selected':'' }}>Medium</option>
                <option value="low" {{ request('priority')=='low' ? 'selected':'' }}>Low</option>
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary btn-sm me-2">Filter</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

{{-- Tasks Table --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td>
                        <strong>{{ $task->title }}</strong>
                        @if($task->description)
                            <br><small class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                        @endif
                    </td>
                    <td>
                        <i class="fas fa-circle priority-{{ $task->priority }} me-1"></i>
                        {{ ucfirst($task->priority) }}
                    </td>
                    <td>
                        <span class="badge badge-{{ $task->status }}">
                            {{ ucwords(str_replace('_',' ',$task->status)) }}
                        </span>
                    </td>
                    <td>{{ $task->due_date ? $task->due_date->format('M d, Y') : '-' }}</td>
                    <td>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Delete this task?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                        No tasks yet. <a href="{{ route('tasks.create') }}">Create your first task!</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $tasks->links() }}</div>
</div>
@endsection
