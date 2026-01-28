@extends('layouts.app')

@section('title', 'Unauthorized')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Unauthorized') }}</div>

                    <div class="card-body">
                        {{ __('You do not have permission to access this page.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
