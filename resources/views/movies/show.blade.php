@extends('layouts.app')

@section('content')

<div class="row">
    <div class="col-md-4">
        <img src="{{ $movie['Poster'] }}" class="img-fluid shadow">
    </div>

    <div class="col-md-8">
        <h2>{{ $movie['Title'] }}</h2>
        <p><strong>Year:</strong> {{ $movie['Year'] }}</p>
        <p><strong>Genre:</strong> {{ $movie['Genre'] }}</p>
        <p>{{ $movie['Plot'] }}</p>

        <form action="{{ route('favorites.store') }}" method="POST">
            @csrf
            <input type="hidden" name="imdb_id" value="{{ $movie['imdbID'] }}">
            <input type="hidden" name="title" value="{{ $movie['Title'] }}">
            <input type="hidden" name="poster" value="{{ $movie['Poster'] }}">

            <button type="submit" class="btn btn-success">
                Add to Favorite
            </button>
        </form>

        <a href="{{ route('movies.index') }}" class="btn btn-secondary mt-2">
            Back
        </a>
    </div>
</div>

@endsection