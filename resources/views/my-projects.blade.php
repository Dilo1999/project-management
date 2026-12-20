@extends('layouts.app')

@section('title', 'My Projects')

@section('content')
    @include('partials.project-overview', [
        'pageTitle' => 'My Projects',
        'pageSubtitle' => 'Projects assigned to you — progress, deadlines and timeline.',
        'timelineTitle' => 'My project timeline',
        'listTitle' => 'My projects',
        'emptyTitle' => 'No projects assigned to you yet',
        'emptyText' => 'Projects assigned to you will appear here. You can also create one yourself.',
    ])
@endsection
