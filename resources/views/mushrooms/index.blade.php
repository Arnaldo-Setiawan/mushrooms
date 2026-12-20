@extends('layouts.app')

@section('title', 'Mushrooms')
@section('content')
    @if (session('pesan'))
        <div class="alert alert-success">{{ session('pesan') }}</div>
    @endif
    @include('mushrooms.searchtry')

    <div class="container-fluid">
        <p class="text-muted">{{ $mushrooms->count() }} mushroom{{ $mushrooms->count() === 1 ? '' : 's' }} found</p>
    </div>

    <div class="row row-cols-1 row-cols-md-6 g-4 m-2">
        @forelse ($mushrooms as $mushroom)
            <div class="col">
                <div class="card">
                    <img src="{{ $mushroom->image_link }}" class="card-img-top" alt="{{ $mushroom->book_name }}">
                    <div class="card-body">
                        <h5 class="card-title">
                            <small>
                                @if ($mushroom->edibility == 'e')
                                    <span class="badge bg-primary rounded-pill">{{ $mushroom->edibility }}</span>
                                @elseif($mushroom->edibility == 'p')
                                    <span class="badge bg-danger rounded-pill">{{ $mushroom->edibility }}</span>
                                @elseif($mushroom->edibility == 'i')
                                    <span class="badge bg-secondary rounded-pill">{{ $mushroom->edibility }}</span>
                                @endif
                                {{ $mushroom->name }}
                            </small>
                        </h5>
                        <small><i>{{ $mushroom->genus_name }} {{ $mushroom->specific_name }} </i></small>


                        <p class="card-text">{{ $mushroom->edibility_notes}}</p>
                        <a href="{{ route('mushrooms.info', $mushroom->slug) }}" class="btn"
                            style="background-color: #cea36f">More info</a>
                        <!-- <p class="card-text">
                                <ul>
                                    @foreach ($mushroom->season as $season)
                                        @if ($season == 's')
                                            <li>Spring</li>
                                        @endif
                                        @if ($season == 'u')
                                            <li>Summer</li>
                                        @endif
                                        @if ($season == 'a')
                                            <li>Autumn</li>
                                        @endif
                                        @if ($season == 'w')
                                            <li>Winter</li>
                                        @endif
                                    @endforeach
                                </ul>
                                </p> -->

                        <!-- @if ($mushroom->enrichable)
                                    <p class="card-text">
                                        Enrichable
                                    </p>
                                @endif
                                @foreach ($mushroom->cap->cap_color as $cap_color)
                                <p>{{ $cap_color }}</p>
                                @endforeach -->

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="alert alert-info">No mushrooms match these filters.</p>
            </div>
        @endforelse
    </div>
@endsection