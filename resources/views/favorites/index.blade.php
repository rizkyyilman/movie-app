@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Favorite Movies</h2>

    <a href="{{ route('movies.index') }}" class="btn btn-secondary">
        ← Back to Movies
    </a>
</div>

<div class="row">
@foreach($favorites as $favorite)
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <img src="{{ $favorite->poster }}" class="card-img-top" style="height:350px; object-fit:cover;">
            <div class="card-body text-center">
                <h6>{{ $favorite->title }}</h6>

                <form action="{{ route('favorites.destroy', $favorite->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">
                        Remove
                    </button>
                </form>
            </div>
        </div>
    </div>
@endforeach
</div>

@endsection