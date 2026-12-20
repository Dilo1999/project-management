@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="page">
    <x-users.page-header
        title="User Management"
        subtitle="Approve new accounts, assign roles and manage your team."
    />

    <x-users.stats-grid
        :total-users="$stats['totalUsers']"
        :super-admins="$stats['superAdmins']"
        :pending-count="$stats['pendingCount']"
    />

    <x-users.pending-requests :pending-users="$pendingUsers" />

    <x-users.user-list :users="$users" />
</div>
@endsection
