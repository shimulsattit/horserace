@extends('admin.layout')

@section('title', 'Edit Blog Post | RaceDay Journal Admin')
@section('heading', 'Edit Blog Post')
@section('subheading', $guide->title)

@section('content')
@include('admin.guides._form', ['action' => route('admin.blog-posts.update', $guide), 'method' => 'PUT'])
@endsection
