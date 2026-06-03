@extends('layout')

@section('content')

<div class="container">

    <h1>Create Post</h1>

    <!-- CREATE POST -->
    <form action="/posts" method="POST">
        @csrf

        <input
            type="text"
            name="title"
            class="form-control mb-2"
            placeholder="Title"
        >

        <textarea
            name="body"
            class="form-control mb-2"
            placeholder="Body"
        ></textarea>

        <button class="btn btn-primary">
            Create Post
        </button>
    </form>

    <hr>

    <h1 class="mb-4">Recent Posts</h1>

@foreach($posts as $post)

<div class="card p-3 mb-3">

    <h3>{{ $post->title }}</h3>

    <p>{{ $post->body }}</p>