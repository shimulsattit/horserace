@extends('layouts.app')

@section('title', 'Edit Event | RaceDay Journal Admin')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container section">
    <h1>Edit event — {{ $event->name }}</h1>
    @if ($errors->any())
        <div class="alert alert-error">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <section class="admin-panel">
        @include('admin.events._form', ['action' => route('admin.manual-events.update', $event), 'method' => 'PUT'])
    </section>
</div>
@endsection
