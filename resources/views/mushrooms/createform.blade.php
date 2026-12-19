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
        <!-- spore_print -->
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
        <h4>Gill</h4>
        <h4>Ring</h4>
        <h4>Stem</h4>
        <h4>Veil</h4>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>


@endsection