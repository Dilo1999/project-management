@props(['user'])

<div class="card p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-semibold text-slate-600">
            {{ strtoupper(mb_substr($user->name, 0, 2)) }}
        </span>
        <div class="min-w-0">
            <p class="truncate font-semibold text-slate-900">{{ $user->name }}</p>
            <p class="truncate text-sm text-slate-500">{{ $user->email }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Requested {{ $user->created_at->diffForHumans() }}</p>
        </div>
    </div>
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
        <form action="{{ route('users.approve', $user) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            @csrf
            <label for="approve-role-{{ $user->id }}" class="sr-only">Role for {{ $user->name }}</label>
            <select id="approve-role-{{ $user->id }}" name="role" required class="input input-sm sm:w-36">
                <option value="developer">Developer</option>
                <option value="designer">Designer</option>
                <option value="normal" selected>Normal</option>
            </select>
            <button type="submit" class="btn-accent btn-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                Approve
            </button>
        </form>
        <form action="{{ route('users.destroy', $user) }}" method="POST"
              onsubmit="return confirm({{ \Illuminate\Support\Js::from('Reject and remove this account request for '.$user->name.'?') }});">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger btn-sm w-full sm:w-auto">Reject</button>
        </form>
    </div>
</div>
