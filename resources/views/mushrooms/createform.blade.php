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
    <div class="mb-3 form-group">
        <label for="name" class="form-label">Colloquial Name of mushroom</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
            aria-describedby="name" value="{{old('name')}}">
        @error('name')
            <div class="text-danger">{{ $message }}</div>
        @enderror

    </div>
    <div class="mb-3">
        <label for="image_link" class="form-label">Add image link</label>
        <input type="text" class="form-control  @error('image_link') is-invalid @enderror" id="image_link"
            value="{{old('image_link')}}" name="image_link" aria-describedby="image_link">
        @error('image_link')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="wikipedia_link" class="form-label">Add wikipedia_link</label>
        <input type="text" class="form-control @error('wikipedia_link') is-invalid @enderror" id="wikipedia_link"
            value="{{old('wikipedia_link')}}" name="wikipedia_link" aria-describedby="wikipedia_link">
        @error('wikipedia_link')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="genus_name" class="form-label">genus_name</label>
        <input type="text" class="form-control @error('genus_name') is-invalid @enderror" id="genus_name"
            value="{{old('genus_name')}}" name="genus_name" aria-describedby="genus_name">
        @error('genus_name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="specific_name" class="form-label">specific_name</label>
        <input type="text" class="form-control @error('specific_name') is-invalid @enderror" id="specific_name"
            value="{{old('genus_name')}}" name="specific_name" aria-describedby="specific_name">
        @error('specific_name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label>edibility</label>
        <div>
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
    <div class="form-check form-group">
        <input class="form-check-input" type="hidden" name="has_bruises" value="0" />
        <input class="form-check-input @error('has_bruises') is-invalid @enderror" type="checkbox" id="has_bruises"
            value="1" name="has_bruises" {{old('has_bruises') == '1' ? 'checked' : ''}}>
        <label class="form-check-label" for="has_bruises">
            has_bruises
        </label>
    </div>
    <p>Spore Print Color</p>
    <div class="col">
        @foreach ($available_colors as $key => $val)
            <input type="checkbox" id="spore_print" name="spore_print[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('spore_print[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <p>Seasons</p>
    <div class="col">
        @foreach ($seasons as $key => $val)
            <input type="checkbox" id="season" name="season[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('season[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <p>Habitats</p>
    <div class="col">
        @foreach ($habitats as $key => $val)
            <input type="checkbox" id="habitat" name="habitat[]" value={{$key}}>
            <label for="grasses">{{ucfirst($val)}}</label><br>
        @endforeach
        @error('habitat[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <h4>Cap</h4>
    cap_size
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Set minimum</label>
        <input type="number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
            name="cap_size_min" min="0" max="99" step="0.01" value="{{old('cap_size_min')}}">
    </div>
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Set maximum</label>
        <input type="number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
            name="cap_size_max" min="0" max="99" step="0.01" value="{{old('cap_size_max')}}">
    </div>
    <p>cap shape</p>
    <div class="col">
        @foreach ($capshape as $key => $val)
            <input type="checkbox" id="capshape" name="capshape[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('capshape[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    cap_suriace
    <div class="col">
        @foreach ($capsurface as $key => $val)
            <input type="checkbox" id="capsurface" name="capsurface[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('capsurface[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    cap_color
    <div class="col">
        @foreach ($available_colors as $key => $val)
            <input type="checkbox" id="cap_color" name="cap_color[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('cap_color[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <h4>Gill</h4>
    gill_attachment
    <div class="col">
        @foreach ($gillAttachment as $key => $val)
            <input type="checkbox" id="gill_attachment" name="gill_attachment[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('gill_attachment[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    gill_spacing
    <div class="form-group">
        <div>
            @foreach ($gillSpacing as $eKey => $eVal)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gill_spacing[]" id={{$eVal}} value={{$eKey}}
                        {{old('gill_spacing[]') == $eKey ? 'checked' : ''}}>
                    <label class="form-check-label" for="gill_spacing[]">{{ucfirst($eVal)}}</label>
                </div>
            @endforeach
            @error('gill_spacing')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    gill_color
    <div class="col">
        @foreach ($available_colors as $key => $val)
            <input type="checkbox" id="gill_color" name="gill_color[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('gill_color[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <h4>Ring</h4>
    has_ring
    <div class="form-check form-group">
        <input class="form-check-input" type="hidden" name="has_ring" value="0" />
        <input class="form-check-input @error('has_ring') is-invalid @enderror" type="checkbox" id="has_ring" value="1"
            name="has_ring" {{old('has_ring') == '1' ? 'checked' : ''}}>
        <label class="form-check-label" for="has_ring">
            has_ring
        </label>
    </div>
    ring_type
    <div class="col">
        @foreach ($ringType as $key => $val)
            <input type="checkbox" id="ring_type" name="ring_type[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('ring_type[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    ring_color
    <div class="col">
        @foreach ($available_colors as $key => $val)
            <input type="checkbox" id="ring_color" name="ring_color[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('ring_color[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <h4>Stem</h4>
    stem_height
    <div class="mb-3">
        <label for="stem_height_min" class="form-label">Set minimum</label>
        <input type="number" class="form-control" id="stem_height" aria-describedby="stem_height" name="stem_height_min"
            min="0" max="99" step="0.01">
    </div>
    <div class="mb-3">
        <label for="stem_height_max" class="form-label">Set maximum</label>
        <input type="number" class="form-control" id="stem_height" aria-describedby="stem_height" name="stem_height_max"
            min="0" max="99" step="0.01">
    </div>
    stem_width
    <div class="mb-3">
        <label for="stem_width_min" class="form-label">Set minimum</label>
        <input type="number" class="form-control" id="stem_width" aria-describedby="stem_width" name="stem_width_min"
            min="0" max="99" step="0.01">
    </div>
    <div class="mb-3">
        <label for="stem_width_max" class="form-label">Set maximum</label>
        <input type="number" class="form-control" id="stem_height" aria-describedby="stem_height" name="stem_width_max"
            min="0" max="99" step="0.01">
    </div>
    stem_root
    <div class="col">
        @foreach ($stemRoot as $key => $val)
            <input type="checkbox" id="ring_color" name="stem_root[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('stem_root[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    stem_surface
    <div class="col">
        @foreach ($capsurface as $key => $val)
            <input type="checkbox" id="stem_surface" name="stem_surface[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('stem_surface[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    stem_color
    <div class="col">
        @foreach ($available_colors as $key => $val)
            <input type="checkbox" id="stem_color" name="stem_color[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('stem_color[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <h4>Veil</h4>
    veil_type
    <div class="form-group">
        <div>
            @foreach ($veilType as $eKey => $eVal)
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="veil_type" id={{$eVal}} value={{$eKey}}
                        {{old('veil_type') == $eKey ? 'checked' : ''}}>
                    <label class="form-check-label" for="veil_type">{{ucfirst($eVal)}}</label>
                </div>
            @endforeach
            @error('veil_type')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    veil_color
    <div class="col">
        @foreach ($available_colors as $key => $val)
            <input type="checkbox" id="veil_color" name="veil_color[]" value={{$key}}>
            <label>{{ucfirst($val)}}</label><br>
        @endforeach
        @error('veil_color[]')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    
    <button type="submit" class="btn btn-primary">Submit</button>
</form>


@endsection