@props([
    'title' => 'User Management',
    'subtitle' => 'Manage and overview all users in the system',
])

<div class="page-head">
    <div>
        <h1 class="page-title">{{ $title }}</h1>
        <p class="page-subtitle">{{ $subtitle }}</p>
    </div>
    {{ $slot }}
</div>
