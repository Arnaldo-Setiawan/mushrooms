@extends('layouts.app')

@section('title', $mushroom ? 'Edit Mushroom' : 'Add Mushroom')

@section('content')
    @php
        $selectedSeasons = old('season', $mushroom?->season ?? []);
        $selectedHabitats = old('habitat', $mushroom?->habitat ?? []);
        $selectedSpores = old('spore_print', $mushroom?->spore_print ?? []);
        $selectedSeasons = is_array($selectedSeasons) ? $selectedSeasons : [];
        $selectedHabitats = is_array($selectedHabitats) ? $selectedHabitats : [];
        $selectedSpores = is_array($selectedSpores) ? $selectedSpores : [];
        $groups = [
            'season' => ['label' => 'Seasons', 'options' => $seasons, 'selected' => $selectedSeasons],
            'habitat' => ['label' => 'Habitats', 'options' => $habitats, 'selected' => $selectedHabitats],
            'spore_print' => ['label' => 'Spore print colors', 'options' => $available_colors, 'selected' => $selectedSpores],
        ];
    @endphp

    <div class="container my-4">
        <h1>{{ $mushroom ? 'Edit mushroom' : 'Add a mushroom' }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                Please correct the errors below.
            </div>
        @endif

        <form action="{{ $mushroom ? route('mushrooms.update', $mushroom) : route('mushrooms.store') }}" method="POST">
            @csrf
            @if ($mushroom)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="name" class="form-label">Common name</label>
                <input id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $mushroom?->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="image_link" class="form-label">Image link</label>
                <input id="image_link" name="image_link" class="form-control @error('image_link') is-invalid @enderror"
                    value="{{ old('image_link', $mushroom?->image_link) }}" required>
                @error('image_link')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="wikipedia_link" class="form-label">Wikipedia link</label>
                <input id="wikipedia_link" name="wikipedia_link" class="form-control @error('wikipedia_link') is-invalid @enderror"
                    value="{{ old('wikipedia_link', $mushroom?->wikipedia_link) }}" required>
                @error('wikipedia_link')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="genus_name" class="form-label">Genus</label>
                    <input id="genus_name" name="genus_name" class="form-control @error('genus_name') is-invalid @enderror"
                        value="{{ old('genus_name', $mushroom?->genus_name) }}" required>
                    @error('genus_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="specific_name" class="form-label">Species</label>
                    <input id="specific_name" name="specific_name" class="form-control @error('specific_name') is-invalid @enderror"
                        value="{{ old('specific_name', $mushroom?->specific_name) }}" required>
                    @error('specific_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <fieldset class="mb-3">
                <legend class="fs-6">Edibility</legend>
                @foreach ($edibilities as $key => $label)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="edibility" id="edibility-{{ $key }}"
                            value="{{ $key }}" @checked(old('edibility', $mushroom?->edibility) === $key) required>
                        <label class="form-check-label" for="edibility-{{ $key }}">{{ ucfirst($label) }}</label>
                    </div>
                @endforeach
                @error('edibility')<div class="text-danger">{{ $message }}</div>@enderror
            </fieldset>

            <div class="mb-3">
                <label for="edibility_notes" class="form-label">Edibility notes</label>
                <textarea id="edibility_notes" name="edibility_notes" class="form-control @error('edibility_notes') is-invalid @enderror"
                    rows="3" required>{{ old('edibility_notes', $mushroom?->edibility_notes) }}</textarea>
                @error('edibility_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-check mb-3">
                <input type="hidden" name="has_bruises" value="0">
                <input class="form-check-input" type="checkbox" id="has_bruises" name="has_bruises" value="1"
                    @checked((bool) old('has_bruises', $mushroom?->has_bruises ?? false))>
                <label class="form-check-label" for="has_bruises">Has bruises</label>
                @error('has_bruises')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            @foreach ($groups as $field => $group)
                <fieldset class="mb-3">
                    <legend class="fs-6">{{ $group['label'] }}</legend>
                    @foreach ($group['options'] as $key => $label)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="{{ $field }}[]" id="{{ $field }}-{{ $key }}"
                                value="{{ $key }}" @checked(in_array((string) $key, array_map('strval', $group['selected']), true))>
                            <label class="form-check-label" for="{{ $field }}-{{ $key }}">{{ ucfirst($label) }}</label>
                        </div>
                    @endforeach
                    @error($field)<div class="text-danger">{{ $message }}</div>@enderror
                    @error($field.'.*')<div class="text-danger">{{ $message }}</div>@enderror
                </fieldset>
            @endforeach

            <button type="submit" class="btn btn-primary">{{ $mushroom ? 'Save changes' : 'Create mushroom' }}</button>
            <a href="{{ route('mushrooms.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
