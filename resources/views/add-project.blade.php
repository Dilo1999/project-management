@extends('layouts.app')

@section('title', 'Add Project')

@section('content')
<div class="page-narrow">
    <nav class="mb-4 flex items-center gap-1.5 text-sm text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-brand-700">Dashboard</a>
        <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
        <span class="text-slate-700 font-medium">New project</span>
    </nav>

    <div class="page-head">
        <div>
            <h1 class="page-title">Create a new project</h1>
            <p class="page-subtitle">The project will be assigned to you. You can change its status at any time.</p>
        </div>
    </div>

    @include('partials.form-errors')

    <form action="{{ route('projects.store') }}" method="POST" class="card">
        @csrf
        <div class="card-body space-y-6">
            <div>
                <label for="name" class="label">Project name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                       class="input" placeholder="e.g. Resort booking website redesign">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="start_date" class="label">Start date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" required class="input">
                </div>
                <div>
                    <label for="end_date" class="label">End date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" required class="input">
                </div>
            </div>

            @include('partials.status-picker', ['selectedStatus' => old('status', 'New')])

            <div>
                <label for="description" class="label">Description <span class="font-normal text-slate-400">(optional)</span></label>
                <textarea id="description" name="description" rows="4" class="input"
                          placeholder="Goals, scope, links — anything the team should know">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 px-5 sm:px-6 py-4 border-t border-slate-100 bg-slate-50/60 rounded-b-2xl">
            <a href="{{ route('home') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Create project
            </button>
        </div>
    </form>
</div>
@endsection
