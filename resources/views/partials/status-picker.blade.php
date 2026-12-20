{{-- Status radio cards. Expects $selectedStatus. --}}
<fieldset>
    <legend class="label">Status</legend>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
        @foreach(\App\Models\Project::STATUS_OPTIONS as $option)
            @php $color = \App\Models\Project::STATUS_COLORS[$option]; @endphp
            <label class="relative cursor-pointer" style="--status: {{ $color }}">
                <input type="radio" name="status" value="{{ $option }}" class="peer sr-only" @checked($selectedStatus === $option)>
                <span class="flex items-center gap-2.5 h-11 px-3.5 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-600 transition
                             hover:border-slate-300 peer-checked:border-[color:var(--status)] peer-checked:text-slate-900 peer-checked:ring-1 peer-checked:ring-[color:var(--status)] peer-checked:bg-slate-50/70 peer-checked:shadow-sm
                             peer-focus-visible:ring-4 peer-focus-visible:ring-brand-500/20">
                    <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-[color:var(--status)]"></span>
                    <span class="truncate">{{ $option }}</span>
                </span>
                <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[color:var(--status)] opacity-0 peer-checked:opacity-100 transition" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
            </label>
        @endforeach
    </div>
</fieldset>
