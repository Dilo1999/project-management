@props(['user'])

@php
    $isSelf = auth()->id() === $user->id;
    $roleLabel = match ($user->role) {
        'super_admin' => 'Super Admin',
        'developer' => 'Developer',
        'designer' => 'Designer',
        default => 'Normal',
    };
    $roleBadge = match ($user->role) {
        'super_admin' => 'badge-accent',
        'developer' => 'badge-brand',
        'designer' => 'badge-violet',
        default => 'badge-neutral',
    };
@endphp

<article class="card card-interactive flex flex-col" data-user-card data-search="{{ Str::lower($user->name.' '.$user->email) }}">
    <div class="flex items-start gap-4 p-5">
        <span class="{{ $user->role === 'super_admin' ? 'avatar' : 'inline-flex items-center justify-center rounded-full bg-slate-100 text-slate-600 font-semibold' }} h-11 w-11 shrink-0 text-sm">
            {{ strtoupper(mb_substr($user->name, 0, 2)) }}
        </span>
        <div class="min-w-0 flex-1">
            <div class="flex items-center gap-2">
                <p class="truncate font-semibold text-slate-900">{{ $user->name }}</p>
                @if($isSelf)
                    <span class="badge badge-neutral !py-0.5">You</span>
                @endif
            </div>
            <p class="truncate text-sm text-slate-500 mt-0.5">{{ $user->email }}</p>
            <span class="badge {{ $roleBadge }} mt-3">{{ $roleLabel }}</span>
        </div>
    </div>

    @if(!$isSelf && $user->role !== 'super_admin')
        <div class="mt-auto flex items-center gap-2 border-t border-slate-100 bg-slate-50/60 px-5 py-3 rounded-b-2xl">
            <form action="{{ route('users.role', $user) }}" method="POST" class="flex flex-1 items-center gap-2 min-w-0">
                @csrf
                @method('PATCH')
                <label for="role-{{ $user->id }}" class="sr-only">Role for {{ $user->name }}</label>
                <select id="role-{{ $user->id }}" name="role" class="input input-sm flex-1 min-w-0">
                    <option value="developer" @selected($user->role === 'developer')>Developer</option>
                    <option value="designer" @selected($user->role === 'designer')>Designer</option>
                    <option value="normal" @selected($user->role === 'normal' || $user->role === 'user')>Normal</option>
                </select>
                <button type="submit" class="btn-primary btn-sm">Save</button>
            </form>
            <form action="{{ route('users.destroy', $user) }}" method="POST"
                  onsubmit="return confirm({{ \Illuminate\Support\Js::from('Remove '.$user->name.'? Their projects and tickets linked to them will be deleted.') }});">
                @csrf
                @method('DELETE')
                <button type="submit" class="icon-btn h-9 w-9 text-slate-400 hover:bg-red-50 hover:text-red-600" aria-label="Remove {{ $user->name }}" title="Remove user">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.94-2.06-2.11-2.06H9.66c-1.17 0-2.11.88-2.11 2.06v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                </button>
            </form>
        </div>
    @elseif(!$isSelf)
        <div class="mt-auto flex justify-end border-t border-slate-100 bg-slate-50/60 px-5 py-3 rounded-b-2xl">
            <form action="{{ route('users.destroy', $user) }}" method="POST"
                  onsubmit="return confirm({{ \Illuminate\Support\Js::from('Remove '.$user->name.'? Their projects and tickets linked to them will be deleted.') }});">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger btn-sm">Remove user</button>
            </form>
        </div>
    @endif
</article>
