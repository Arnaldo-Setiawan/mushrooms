@extends('layouts.app')

@section('title', 'Mushrooms')
@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{url('/processForm')}}" method="POST" class="mx-5 my-3">
        @csrf
        <h2>Create New Mushroom</h2>
        <h4>General details</h4>
        <div class="row">
            <div class="mb-3 form-group col">
                <label for="name" class="form-label">Colloquial Name of mushroom</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                    aria-describedby="name" value="{{old('name')}}">
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

            </div>
            <div class="mb-3 col">
                <label for="image_link" class="form-label">Add image link</label>
                <input type="text" class="form-control  @error('image_link') is-invalid @enderror" id="image_link"
                    value="{{old('image_link')}}" name="image_link" aria-describedby="image_link">
                @error('image_link')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3 col">
                <label for="wikipedia_link" class="form-label">Add wikipedia_link</label>
                <input type="text" class="form-control @error('wikipedia_link') is-invalid @enderror" id="wikipedia_link"
                    value="{{old('wikipedia_link')}}" name="wikipedia_link" aria-describedby="wikipedia_link">
                @error('wikipedia_link')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="mb-3 col">
                <label for="genus_name" class="form-label">genus_name</label>
                <input type="text" class="form-control @error('genus_name') is-invalid @enderror" id="genus_name"
                    value="{{old('genus_name')}}" name="genus_name" aria-describedby="genus_name">
                @error('genus_name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3 col">
                <label for="specific_name" class="form-label">specific_name</label>
                <input type="text" class="form-control @error('specific_name') is-invalid @enderror" id="specific_name"
                    value="{{old('genus_name')}}" name="specific_name" aria-describedby="specific_name">
                @error('specific_name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label class="d-flex justify-content-center align-items-center">edibility</label>
            <br>
            <div class="d-flex justify-content-center align-items-center">
                @foreach ($edibilities as $eKey => $eVal)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="edibility" id={{$eVal}} value={{$eKey}}
                            {{old('edibility') == $eKey ? 'checked' : ''}}>
                        <label class="form-check-label" for="edibility">{{ucfirst($eVal)}}</label>
                    </div>
                @endforeach
                @error('edibility')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="form-group">
            <label for="edibility_notes">edibility_notes</label>
            <textarea class="form-control @error('edibility_notes') is-invalid @enderror" id="edibility_notes" rows="3"
                name="edibility_notes">{{old('edibility_notes')}}</textarea>
        </div>
        <br>
        <div class="d-flex justify-content-center align-items-center">
            <div class="form-check">
                <input class="form-check-input" type="hidden" name="has_bruises" value="0" />
                <input class="form-check-input @error('has_bruises') is-invalid @enderror" type="checkbox" id="has_bruises"
                    value="1" name="has_bruises" {{old('has_bruises') == '1' ? 'checked' : ''}}>
                <label class="form-check-label" for="has_bruises">
                    has_bruises
                </label>
            </div>
        </div>
        <div class="row">
            <div class="mb-3 col">
                <p>Spore Print Color</p>

                <div class="row">
                    @foreach ($available_colors as $key => $val)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="spore_print" name="spore_print[]"
                                    value={{$key}}>
                                <label class="form-check-label">{{ucfirst($val)}}</label><br>
                            </div>
                        </div>
                    @endforeach
                    @error('spore_print[]')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col">
                <p>Seasons</p>
                @foreach ($seasons as $key => $val)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="season" name="season[]" value={{$key}}>
                        <label class="form-check-label">{{ucfirst($val)}}</label><br>
                    </div>
                @endforeach
                @error('season[]')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3 col">

                <p>Habitats</p>
                <div class="row">
                    @foreach ($habitats as $key => $val)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="habitat" name="habitat[]" value={{$key}}>
                                <label class="form-check-label" for="grasses">{{ucfirst($val)}}</label>
                            </div>
                        </div>

                    @endforeach
                    @error('habitat[]')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>


        <hr>
        <h4>Cap</h4>
        <div class="container">
            <div class="row gx-3 justify-content-center">

                <div class="col-lg-3 col-md-6 rounded-2 border p-3">
                    cap_size
                    <div class="mb-3">
                        <label for="cap_size_min" class="form-label">Set minimum</label>
                        <input type="number" class="form-control" id="cap_size_min" aria-describedby="emailHelp"
                            name="cap_size_min" min="0" max="99" step="0.01" value="{{old('cap_size_min')}}">
                    </div>
                    <div class="mb-3">
                        <label for="cap_size_max" class="form-label">Set maximum</label>
                        <input type="number" class="form-control" id="cap_size_max" aria-describedby="emailHelp"
                            name="cap_size_max" min="0" max="99" step="0.01" value="{{old('cap_size_max')}}">
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 rounded-2 border p-3">
                    <p>cap shape</p>
                    <div class="row">
                        @foreach ($capshape as $key => $val)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="capshape" name="capshape[]"
                                        value={{$key}}>
                                    <label class="form-check-label">{{ucfirst($val)}}</label>
                                </div>
                            </div>
                        @endforeach
                        @error('capshape[]')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 rounded-2 border p-3">
                    cap_suriace
                    <div class="row">
                        @foreach ($capsurface as $key => $val)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="capsurface" name="capsurface[]"
                                        value={{$key}}>
                                    <label class="form-check-label">{{ucfirst($val)}}</label><br>
                                </div>
                            </div>

                        @endforeach
                        @error('capsurface[]')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 rounded-2 border p-3">
                    cap_color
                    <div class="row">
                        @foreach ($available_colors as $key => $val)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="cap_color" name="cap_color[]"
                                        value={{$key}}>
                                    <label class="form-check-label">{{ucfirst($val)}}</label><br>
                                </div>
                            </div>
                        @endforeach
                        @error('cap_color[]')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <h4>Gill</h4>

        <div class="container">
            <div class="row gx-3">
                <div class="col-lg-4 col-md-12 rounded-2 border p-3">
                    gill_attachment
                    <div class="row">
                        @foreach ($gillAttachment as $key => $val)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="gill_attachment" name="gill_attachment[]" value={{$key}}>
                                    <label>{{ucfirst($val)}}</label><br>
                                </div>
                            </div>
                        @endforeach
                        @error('gill_attachment[]')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 rounded-2 border p-3">
                    gill_spacing
                    <div class="row">
                        @foreach ($gillSpacing as $eKey => $eVal)
                            <div class="col-md-6">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gill_spacing[]" id={{$eVal}}
                                        value={{$eKey}}{{old('gill_spacing[]') == $eKey ? 'checked' : ''}}>
                                    <label class="form-check-label" for="gill_spacing[]">{{ucfirst($eVal)}}</label>
                                </div>
                            </div>

                        @endforeach
                        @error('gill_spacing')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 rounded-2 border p-3">
                    gill_color
                    <div class="row">
                        @foreach ($available_colors as $key => $val)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="gill_color" name="gill_color[]" value={{$key}}>
                                    <label>{{ucfirst($val)}}</label><br>
                                </div>
                            </div>
                        @endforeach
                        @error('gill_color[]')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <hr>

        <h4>Ring</h4>
        <div class="container">
            <div class="row gx-3 ">

                <div class="col-lg-4 col-md-12">
                    has_ring
                    <div class="form-check form-group">
                        <input class="form-check-input" type="hidden" name="has_ring" value="0" />
                        <input class="form-check-input @error('has_ring') is-invalid @enderror" type="checkbox"
                            id="has_ring" value="1" name="has_ring" {{old('has_ring') == '1' ? 'checked' : ''}}>
                        <label class="form-check-label" for="has_ring">
                            has_ring
                        </label>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    ring_type
                    <div class="row">
                        @foreach ($ringType as $key => $val)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="ring_type" name="ring_type[]" value={{$key}}>
                                    <label>{{ucfirst($val)}}</label><br>
                                </div>
                            </div>

                        @endforeach
                        @error('ring_type[]')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    ring_color
                    <div class="row">
                        @foreach ($available_colors as $key => $val)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="ring_color" name="ring_color[]" value={{$key}}>
                                    <label>{{ucfirst($val)}}</label><br>
                                </div>
                            </div>

                        @endforeach
                        @error('ring_color[]')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>
        </div>
        <hr>
        <h4>Stem</h4>

        <div class="container">
            <div class="row gx-1 ">

                <div class="col-md-6 rounded-2 border p-3 rounded-2">
                    stem_height
                    <div class="mb-3">
                        <label for="stem_height_min" class="form-label">Set minimum</label>
                        <input type="number" class="form-control" id="stem_height" aria-describedby="stem_height"
                            name="stem_height_min" min="0" max="99" step="0.01">
                    </div>
                    <div class="mb-3">
                        <label for="stem_height_max" class="form-label">Set maximum</label>
                        <input type="number" class="form-control" id="stem_height" aria-describedby="stem_height"
                            name="stem_height_max" min="0" max="99" step="0.01">
                    </div>
                </div>

                <div class="col-md-6 rounded-2 border p-3 rounded-2 ">
                    stem_width
                    <div class="mb-3">
                        <label for="stem_width_min" class="form-label">Set minimum</label>
                        <input type="number" class="form-control" id="stem_width" aria-describedby="stem_width"
                            name="stem_width_min" min="0" max="99" step="0.01">
                    </div>
                    <div class="mb-3">
                        <label for="stem_width_max" class="form-label">Set maximum</label>
                        <input type="number" class="form-control" id="stem_height" aria-describedby="stem_height"
                            name="stem_width_max" min="0" max="99" step="0.01">
                    </div>
                </div>

            </div>
        </div>
        <div class="container">
            <div class="row gx-1 ">

                <div class="col-lg-4 col-md-12 border p-3 rounded-2">
                    stem_root
                    <div class="row">
                        @foreach ($stemRoot as $key => $val)

                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="ring_color" name="stem_root[]" value={{$key}}>
                                    <label>{{ucfirst($val)}}</label>
                                </div>
                            </div>
                        @endforeach
                        @error('stem_root[]')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 border p-3 rounded-2">
                    stem_surface
                    <div class="row">
                        @foreach ($capsurface as $key => $val)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="stem_surface" name="stem_surface[]" value={{$key}}>
                                    <label>{{ucfirst($val)}}</label>
                                </div>
                            </div>

                        @endforeach
                        @error('stem_surface[]')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 border p-3 rounded-2">
                    stem_color
                    <div class="row">
                        @foreach ($available_colors as $key => $val)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" id="stem_color" class="form-check-input" name="stem_color[]" value={{$key}}>
                                    <label>{{ucfirst($val)}}</label><br>
                                </div>
                            </div>
                        @endforeach
                        @error('stem_color[]')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <hr>
        <h4>Veil</h4>

        <div class="container">
            <div class="row gx-1 ">

                <div class="col-md-6">
                    veil_type
                    <div class="row">
                            @foreach ($veilType as $eKey => $eVal)
                            <div class="col-md-6">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="veil_type" id={{$eVal}} value={{$eKey}}
                                        {{old('veil_type') == $eKey ? 'checked' : ''}}>
                                    <label class="form-check-label" for="veil_type">{{ucfirst($eVal)}}</label>
                                </div>                                
                            </div>

                            @endforeach
                            @error('veil_type')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    veil_color
                    <div class="row">
                        @foreach ($available_colors as $key => $val)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="veil_color" name="veil_color[]" value={{$key}}>
                                    <label>{{ucfirst($val)}}</label><br>
                                </div>
                            </div>

                        @endforeach
                        @error('veil_color[]')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

            </div>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>


@endsection