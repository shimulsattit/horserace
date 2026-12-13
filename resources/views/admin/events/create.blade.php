@extends('layouts.app')

@section('title', 'Add Event | RaceDay Journal Admin')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container section">
    <h1>Add event manually</h1>
    @if ($errors->any())
        <div class="alert alert-error">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <section class="admin-panel">
        @include('admin.events._form', ['action' => route('admin.manual-events.store'), 'method' => 'POST'])
    </section>
</div>
@endsection
