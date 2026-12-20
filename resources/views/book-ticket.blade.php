@extends('layouts.app')

@section('title', 'Book Ticket')

@section('content')
<div class="page-narrow">
    <div class="page-head">
        <div>
            <h1 class="page-title">Book a ticket</h1>
            <p class="page-subtitle">Send an urgent task straight to a teammate's inbox.</p>
        </div>
    </div>

    @include('partials.form-errors')

    <div class="grid grid-cols-1 gap-6">
        <div class="relative overflow-hidden rounded-2xl border border-rose-200/70 bg-gradient-to-br from-rose-50 to-white p-5">
            <div class="flex items-start gap-4">
                <span class="icon-tile bg-rose-500 text-white shadow-md shadow-rose-500/30">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z"/></svg>
                </span>
                <div class="text-sm">
                    <p class="font-semibold text-slate-900">How tickets work</p>
                    <p class="mt-1 text-slate-600 leading-relaxed">The assignee can accept or decline it in <span class="font-medium">My Messages</span>. When they finish, they add a completion note and the ticket is marked done.</p>
                </div>
            </div>
        </div>

        <form action="{{ route('tickets.store') }}" method="POST" class="card">
            @csrf
            <div class="card-body space-y-6">
                <div>
                    <label for="assigned_to_user_id" class="label">Assign to</label>
                    <select id="assigned_to_user_id" name="assigned_to_user_id" required class="input">
                        <option value="">Select a teammate</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to_user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="description" class="label">Task description</label>
                    <textarea id="description" name="description" rows="6" required class="input"
                              placeholder="What needs to be done, by when, and any links or context…">{{ old('description') }}</textarea>
                    <p class="hint">Be specific — this is what the assignee sees first.</p>
                </div>
            </div>

            <div class="flex justify-end px-5 sm:px-6 py-4 border-t border-slate-100 bg-slate-50/60 rounded-b-2xl">
                <button type="submit" class="btn-primary w-full sm:w-auto">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/></svg>
                    Send ticket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
