@extends('admin.layout')

@section('title', 'Add Blog Post | RaceDay Journal Admin')
@section('heading', 'Add Blog Post')
@section('subheading', 'Write a new guide or blog post. Save as draft until it is ready to publish.')

@section('content')
@include('admin.guides._form', ['action' => route('admin.blog-posts.store'), 'method' => 'POST'])
@endsection
