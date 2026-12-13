@extends('admin.layout')

@section('title', 'Edit Event | RaceDay Journal Admin')
@section('heading', 'Edit Event')
@section('subheading', $event->name)

@section('topbar-actions')
    @if ($event->isPublished())
        <a class="btn btn-ghost" href="{{ route('events.show', $event->slug) }}" target="_blank" rel="noopener">View event ↗</a>
    @endif
@endsection

@section('content')
@include('admin.events._form', ['action' => route('admin.manual-events.update', $event), 'method' => 'PUT'])
@endsection
