@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
@php
    $isCreator = $project->user_id === auth()->id();
    $isAssignee = $project->assigned_to === auth()->user()?->name;
@endphp
<div class="page-narrow">
    <nav class="mb-4 flex items-center gap-1.5 text-sm text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-brand-700">Dashboard</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
        <span class="truncate text-slate-700 font-medium">{{ $project->name }}</span>
    </nav>

    <div class="page-head">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="page-title">Edit project</h1>
                <x-status-badge :status="$project->status" />
            </div>
            <p class="page-subtitle">Update details, reassign or change the status of <span class="font-medium text-slate-700">{{ $project->name }}</span>.</p>
        </div>
    </div>

    @include('partials.form-errors')

    <form action="{{ route('projects.update', $project) }}" method="POST" class="card">
        @csrf
        @method('PUT')
        <div class="card-body space-y-6">
            <div>
                <label for="name" class="label">Project name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $project->name) }}" required
                       class="input" placeholder="Enter project name">
            </div>

            <div>
                <label for="assigned_to" class="label">Assigned to</label>
                <select id="assigned_to" name="assigned_to" required class="input">
                    <option value="">Select team member</option>
                    @foreach($users as $member)
                        <option value="{{ $member->name }}" {{ old('assigned_to', $project->assigned_to) === $member->name ? 'selected' : '' }}>{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="label">Start date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', \Carbon\Carbon::parse($project->start_date)->format('Y-m-d')) }}" required class="input">
                </div>
                <div>
                    <label for="end_date" class="label">End date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', \Carbon\Carbon::parse($project->end_date)->format('Y-m-d')) }}" required class="input">
                </div>
            </div>

            @include('partials.status-picker', ['selectedStatus' => old('status', $project->status)])

            <div>
                <label for="description" class="label">Description <span class="font-normal text-slate-400">(optional)</span></label>
                <textarea id="description" name="description" rows="4" class="input"
                          placeholder="Enter project description">{{ old('description', $project->description) }}</textarea>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 px-5 sm:px-6 py-4 border-t border-slate-100 bg-slate-50/60 rounded-b-2xl">
            <a href="{{ route('home') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Save changes</button>
        </div>
    </form>

    @if($isCreator || $isAssignee)
        <div class="card mt-6 border-red-200/70">
            <div class="card-body flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-slate-900">Delete this project</h2>
                    <p class="text-sm text-slate-500 mt-0.5">This permanently removes the project and its timeline history.</p>
                </div>
                <form id="delete-project-form" action="{{ route('projects.destroy', $project) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this project?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger w-full sm:w-auto">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.94-2.06-2.11-2.06H9.66c-1.17 0-2.11.88-2.11 2.06v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                        Delete project
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
