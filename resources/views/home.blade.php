<div>
@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <div class="container">
        <div class="jumbotron text-center">
            <h1 class="display-4">Welcome to Laravel CRUD App</h1>
            <p class="lead">Manage your students and jurusans with ease.</p>
            <hr class="my-4">
            <p>Use the navigation below to get started.</p>
            <p class="lead">
                <a class="btn btn-primary btn-lg" href="{{ route('students.index') }}" role="button">View Students</a>
                <a class="btn btn-success btn-lg" href="{{ route('jurusans.index') }}" role="button">View Jurusans</a>
            </p>
        </div>
    </div>
@endsection
</div>
