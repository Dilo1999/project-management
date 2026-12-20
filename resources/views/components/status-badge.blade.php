@props(['status'])

@php
    // Project statuses (App\Models\Project::STATUS_OPTIONS) and ticket statuses share one visual language.
    $variant = match ($status) {
        'New' => 'badge-neutral',
        'On' => 'badge-info',
        'Pause' => 'badge-warning',
        'Waiting For Approval' => 'badge-violet',
        'Completed', 'done' => 'badge-success',
        'Ticked Task' => 'badge-rose',
        'open' => 'badge-warning',
        'accepted' => 'badge-info',
        'rejected' => 'badge-danger',
        default => 'badge-neutral',
    };
    $label = in_array($status, ['open', 'accepted', 'done', 'rejected'], true) ? ucfirst($status) : $status;
@endphp

<span {{ $attributes->merge(['class' => "badge badge-dot $variant"]) }}>{{ $label }}</span>
