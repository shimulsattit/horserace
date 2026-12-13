@extends('admin.layout')

@section('title', 'Add Event | RaceDay Journal Admin')
@section('heading', 'Add Event')
@section('subheading', 'Add a race meeting or festival to the schedule manually.')

@section('content')
@include('admin.events._form', ['action' => route('admin.manual-events.store'), 'method' => 'POST'])
@endsection
