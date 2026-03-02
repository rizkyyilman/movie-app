@extends('layouts.app')

@section('content')

<h2 class="mb-4">Movie List</h2>

<form method="GET" action="{{ route('movies.index') }}" class="form-inline mb-4">
    <input type="text" name="search" value="{{ request('search') }}" 
           class="form-control mr-2" placeholder="Search movie...">
    <button type="submit" class="btn btn-primary">Search</button>
</form>

@if(!empty($error))
    <div class="alert alert-warning text-center">
        {{ $error }}
    </div>
@endif


<div class="row" id="movie-container">

@forelse($movies as $movie)

    <div class="col-md-3 mb-4">
        <div class="card shadow-sm h-100">
            <img src="{{ $movie['Poster'] ?? 'https://via.placeholder.com/300x450?text=No+Image' }}"
                 loading="lazy"
                 class="card-img-top"
                 style="height:400px; object-fit:cover;">

            <div class="card-body text-center">
                <h6>{{ $movie['Title'] ?? 'No Title' }}</h6>
                <p class="text-muted">{{ $movie['Year'] ?? '-' }}</p>
            </div>
        </div>
    </div>

@empty

    @if($searched)
        <div class="col-12 text-center mt-5">
            <h4 class="text-danger">Film tidak ditemukan</h4>
            <p>Coba gunakan kata kunci lain.</p>
        </div>
    @endif

@endforelse

</div>

@endsection
<script>
let page = 1;
let loading = false;

window.addEventListener('scroll', function () {

    if (loading) return;

    if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 200) {

        loading = true;
        page++;

        const search = new URLSearchParams(window.location.search).get('search') || '';

        fetch(`?search=${search}&page=${page}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {

            if (data.length === 0) return;

            const container = document.getElementById('movie-container');

            data.forEach(movie => {

                const poster = movie.Poster !== "N/A"
                    ? movie.Poster
                    : "https://via.placeholder.com/300x450?text=No+Image";

                container.innerHTML += `
                    <div class="col-md-3 mb-4">
                        <div class="card shadow-sm h-100">
                            <img src="${poster}"
                                 loading="lazy"
                                 class="card-img-top"
                                 style="height:400px; object-fit:cover;">
                            <div class="card-body text-center">
                                <h6>${movie.Title}</h6>
                                <p class="text-muted">${movie.Year}</p>
                            </div>
                        </div>
                    </div>
                `;
            });

            loading = false;
        });
    }
});
</script>