<h2>Movie List</h2>

<form method="GET">
    <input type="text" name="search" value="{{ $search }}">
    <button type="submit">Search</button>
</form>

<hr>

@if(isset($movies['Search']))
    @foreach($movies['Search'] as $movie)
        <div style="margin-bottom:20px;">
            <h3>{{ $movie['Title'] }}</h3>
            <img src="{{ $movie['Poster'] }}" width="100">
            <p>{{ $movie['Year'] }}</p>
        </div>
    @endforeach
@else
    <p>No data found.</p>
@endif