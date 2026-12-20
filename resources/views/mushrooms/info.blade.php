@extends('layouts.app')
@section('title', 'Mushroom Info')

@section('content')

    @if ($mushroom)
        @if (session('pesan'))
            <div class="alert alert-success alert-dismissible">{{ session('pesan') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-3 m-2">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src={{ $mushroom->image_link }} class="img-fluid rounded-start" alt={{$mushroom->name}}>
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h4 class="card-title"><strong>{{ $mushroom->name }}</strong>
                            @if ($mushroom->edibility == 'p')
                                <span class="badge rounded-pill text-bg-danger">Poisonous</span>
                            @elseif($mushroom->edibility == 'e')
                                <span class="badge rounded-pill text-bg-success">Edible</span>
                            @elseif($mushroom->edibility == 'i')
                                <span class="badge rounded-pill text-bg-secondary">Inedible</span>
                            @endif
                        </h4>
                        <p class="class-text"><i>{{ $mushroom->genus_name }} {{ $mushroom->specific_name }}</i>
                        </p>
                        <p class="card-text">{{$mushroom->edibility_notes}}</p>
                        <p class="card-text">
                            Available during:
                            @foreach ($mushroom->season as $season)
                                @if ($season == 's')
                                    <!-- <li>Spring</li> -->
                                    <span class="badge rounded-pill text-bg-success">Spring</span>
                                @endif
                                @if ($season == 'u')
                                    <!-- <li>Summer</li> -->
                                    <span class="badge rounded-pill text-bg-warning">Summer</span>
                                @endif
                                @if ($season == 'a')
                                    <!-- <li>Autumn</li> -->
                                    <span class="badge rounded-pill text-bg-danger">Autumn</span>
                                @endif
                                @if ($season == 'w')
                                    <!-- <li>Winter</li> -->
                                    <span class="badge rounded-pill text-bg-primary">Winter</span>
                                @endif
                            @endforeach
                        </p>
                        <p class="class-text">
                            Habitats include:
                            @foreach ($mushroom->habitat as $habitat)
                                <span class="badge rounded-pill text-bg-success">
                                    {{ $habitats[$habitat] }}
                                </span>
                            @endforeach
                        </p>
                        <p class="class-text">
                            Produces
                            @foreach ($mushroom->spore_print as $sp)
                                {{ $available_colors[$sp] }}
                                @if (!$loop->last),@endif
                            @endforeach

                            coloured spores.
                        </p>
                        <a class="btn btn-primary" href={{ $mushroom->wikipedia_link }}>More information</a>
                        @auth
                            @if (auth()->user()->role === 'admin')
                                <div class="mt-3 d-flex gap-2">
                                    <a href="{{ route('mushrooms.edit', $mushroom) }}" class="btn btn-warning">Edit</a>
                                    <form method="POST" action="{{ route('mushrooms.destroy', $mushroom) }}"
                                        onsubmit="return confirm('Delete this mushroom?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>

                    <div class="row row-cols-1 row-cols-md-3 g-4 m-2">
                        @if ($mushroom->cap)
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Cap Notes</h5>
                                        <p class="card-text">
                                            @if ($mushroom->cap->cap_size == '[?]')
                                                Cap does not have a determinate diameter.
                                            @elseif(count($mushroom->cap->cap_size) == 1)
                                                Cap diameter is {{ $mushroom->cap->cap_size[0] }}cm.
                                            @else
                                                Cap diameter ranges from {{$mushroom->cap->cap_size[0]}} to
                                                {{$mushroom->cap->cap_size[1]}} cm.
                                            @endif
                                        </p>
                                        <p class="card-text">
                                            Shape may be
                                            <br>
                                            @foreach($mushroom->cap->cap_shape as $cap_shape)
                                                <span class="badge rounded-pill text-bg-success">{{ $capshape[$cap_shape] }}</span>
                                            @endforeach
                                        </p>
                                        <p class="card-text">Surface texture
                                            <br>
                                            @foreach ($mushroom->cap->cap_suriace as $caps)
                                                <span class="badge rounded-pill text-bg-success">{{ $capsurface[$caps] }}</span>
                                            @endforeach
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($mushroom->gill)
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Gill Notes</h5>

                                        <p class="card-text">
                                            Gill colour may be
                                            <br>
                                            @foreach ($mushroom->gill->gill_color as $gc)
                                                <span class="badge rounded-pill text-bg-success">
                                                    {{$available_colors[$gc] }}
                                                </span>
                                            @endforeach
                                        </p>
                                        <p class="card-text">
                                            Gill attachment:
                                            <br>
                                            @foreach ($mushroom->gill->gill_attachment as $ga)
                                                <span class="badge rounded-pill text-bg-success">
                                                    {{$gillA[$ga]}}
                                                </span>
                                            @endforeach
                                        </p>

                                        <p class="card-text">
                                            Gill spacing is
                                            <br>
                                            @foreach ($mushroom->gill->gill_spacing as $gs)
                                                <span class="badge rounded-pill text-bg-success">
                                                    {{ $gillSpacing[$gs] }}
                                                </span>
                                            @endforeach
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($mushroom->stem)
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Stem Notes</h5>

                                        <p class="card-text">
                                            @if ($mushroom->stem->stem_height == '[?]')
                                                Stem does not have a determinate height.

                                            @elseif(count($mushroom->stem->stem_height) == 1)
                                                Height averages around {{ $mushroom->stem->stem_height[0] }}mm.
                                            @else
                                                Height ranges from {{ $mushroom->stem->stem_height[0] }} mm to
                                                {{ $mushroom->stem->stem_height[1] }}mm.
                                            @endif
                                        </p>
                                        <p class="card-text">
                                            @if ($mushroom->stem->stem_width == '[?]' || $mushroom->stem->stem_width == NULL)
                                                Stem does not have a determinate width.
                                            @elseif(count($mushroom->stem->stem_width) == 1)
                                                Width averages around {{ $mushroom->stem->stem_width[0] }}mm.
                                            @else
                                                Width ranges from {{ $mushroom->stem->stem_width[0] }} mm to
                                                {{ $mushroom->stem->stem_width[1] }} mm.
                                            @endif
                                        </p>
                                        <p class="card-text">
                                            Root traits:
                                            <br>

                                            @foreach ($mushroom->stem->stem_root as $sr)
                                                <span class="badge text-bg-success">{{ $stemRoot[$sr] }}</span>

                                            @endforeach
                                        </p>
                                        <p class="card-text">
                                            Stem surface is
                                            @if ($mushroom->stem->stem_surface == 'f')
                                                This mushroom has no surface.
                                            @else
                                                <br>
                                                @foreach ($mushroom->stem->stem_surface as $su)
                                                    <span class="badge text-bg-success">
                                                        {{$capsurface[$su] }}
                                                    </span>
                                                @endforeach
                                            @endif
                                        </p>
                                        <p class="card-text">
                                            Stem colour may be
                                            @foreach ($mushroom->stem->stem_color as $ga)
                                                <span class="badge text-bg-success">{{$available_colors[trim($ga)] }}</span>
                                            @endforeach
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($mushroom->veil)
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Veil Notes</h5>
                                        <p class="card-text">
                                            This mushroom has a
                                            {{$veilType[$mushroom->veil->veil_type] }}
                                            veil.
                                            <br>
                                            @foreach ($mushroom->veil->veil_color as $ga)
                                                <span class="badge text-bg-success">
                                                    {{$available_colors[$ga] }}
                                                </span>
                                            @endforeach
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($mushroom->ring)
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Ring Notes</h5>
                                        <p class="card-text">

                                            @if($mushroom->ring->has_ring)
                                                Ring type:
                                                @foreach ($mushroom->ring->ring_type as $ga)
                                                    <span class="badge text-bg-success">
                                                        {{ $ringType[$ga] }}
                                                    </span>
                                                @endforeach

                                                <br>

                                                @foreach ($mushroom->ring->ring_color as $ga)
                                                    <span class="badge text-bg-success">
                                                        {{$available_colors[$ga] }}
                                                    </span>

                                                @endforeach
                                            @else
                                                No ring
                                            @endif

                                        </p>
                                    </div>
                        @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-danger" role="alert">
            Mushroom not found!
        </div>

    @endif
@endsection