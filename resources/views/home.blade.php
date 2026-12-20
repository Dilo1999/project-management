@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @include('partials.project-overview', [
        'pageTitle' => 'Dashboard',
        'pageSubtitle' => 'A live overview of every project, its timeline and what needs attention.',
        'timelineTitle' => 'Project timeline',
        'listTitle' => 'All projects',
        'emptyTitle' => 'No projects yet',
        'emptyText' => 'Create your first project to start tracking timelines and status changes.',
    ])
@endsection
