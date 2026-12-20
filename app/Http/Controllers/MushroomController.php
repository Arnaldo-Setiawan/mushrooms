<?php

namespace App\Http\Controllers;

use App\Models\Cap;
use App\Models\Gill;
use App\Models\Mushroom;
use App\Models\Ring;
use App\Models\Stem;
use App\Models\Veil;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MushroomController extends Controller
{
    public function index(): View
    {
        return view('mushrooms.index', ['mushrooms' => Mushroom::all()]);
    }

    public function search(Request $request): View
    {
        $filters = $request->validate([
            'searchName' => ['nullable', 'string', 'max:100'],
            'searchEdible' => ['nullable', Rule::in(['e', 'i', 'p'])],
            'searchBruise' => ['nullable', Rule::in(['0', '1'])],
            'searchSeason' => ['nullable', Rule::in(['s', 'u', 'a', 'w'])],
            'searchHabitat' => ['nullable', Rule::in(['g', 'l', 'm', 'p', 'h', 'u', 'w', 'd'])],
            'searchSporePrintColor' => ['nullable', Rule::in(['n', 'b', 'g', 'r', 'p', 'u', 'e', 'w', 'y', 'l', 'o', 'k', 'f', '?'])],
        ]);

        $mushrooms = Mushroom::query()
            ->when($filters['searchName'] ?? null, function (Builder $query, string $searchName) {
                $query->where(function (Builder $query) use ($searchName) {
                    $query->where('name', 'like', '%'.$searchName.'%')
                        ->orWhere('genus_name', 'like', '%'.$searchName.'%');
                });
            })
            ->when($filters['searchEdible'] ?? null, function (Builder $query, string $edibility) {
                $query->where('edibility', $edibility);
            })
            ->when(
                array_key_exists('searchBruise', $filters) && $filters['searchBruise'] !== null,
                function (Builder $query) use ($filters) {
                    $query->where('has_bruises', $filters['searchBruise']);
                }
            )
            ->when($filters['searchSeason'] ?? null, function (Builder $query, string $season) {
                $query->whereJsonContains('season', $season);
            })
            ->when($filters['searchHabitat'] ?? null, function (Builder $query, string $habitat) {
                $query->whereJsonContains('habitat', $habitat);
            })
            ->when($filters['searchSporePrintColor'] ?? null, function (Builder $query, string $color) {
                $query->whereJsonContains('spore_print', $color);
            })
            ->get();

        return view('mushrooms.index', ['mushrooms' => $mushrooms]);
    }

    public function filter(Request $request): View
    {
        $search = $request->input('search');
        $results = Mushroom::where('name', 'like', '%'.$search.'%')
            ->orWhere('book_name', 'like', '%'.$search.'%')
            ->get();

        return view('mushrooms.index', ['mushrooms' => $results]);
    }

    #create
    public function create()
    {
        include_once app_path('Helpers/commonlists.php');
        return view(
            'mushrooms.createform',
            [
                'capshape' => getcapShape(),
                'capsurface' => getcapSurface(),
                'available_colors' => getAvailableColors(),
                'gillAttachment' => getgillAttachment(),
                'gillSpacing' => getgillSpacing(),
                'stemRoot' => getstemRoot(),
                'ringType' => getringType(),
                'veilType' => getveilType(),
                'habitats' => gethabitats(),
                'seasons' => getSeasons(),
                'edibilities' => getEdibility()
            ]
        );
    }
    public function edit(Mushroom $mushroom)
    {
        include_once app_path('Helpers/commonlists.php');

        // $mushroom = Mushroom::where('slug', $slug)->firstOrFail();
        return view('mushrooms.edit', [
            'mushroom' => $mushroom,
            'capshape' => getcapShape(),
            'capsurface' => getcapSurface(),
            'available_colors' => getAvailableColors(),
            'gillAttachment' => getgillAttachment(),
            'gillSpacing' => getgillSpacing(),
            'stemRoot' => getstemRoot(),
            'ringType' => getringType(),
            'veilType' => getveilType(),
            'habitats' => gethabitats(),
            'seasons' => getSeasons(),
            'edibilities' => getEdibility()
        ]);
    }
    public function validate(Request $request)
    {
        $validateData = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'image_link' => ['required', 'string', 'max:500'],
            'wikipedia_link' => ['required', 'string', 'max:500'],
            'genus_name' => ['required', 'string', 'alpha', 'max:100'],
            'specific_name' => ['required', 'string', 'alpha', 'max:100'],
            'edibility' => ['required', Rule::in(['e', 'i', 'p'])],
            'edibility_notes' => ['required', 'string', 'max:100'],
            'has_bruises' => ['nullable', Rule::in(['0', '1'])],
            'season' => ['required', 'array'],
            'season.*' => [Rule::in(['s', 'u', 'a', 'w'])],
            'habitat' => ['required', 'array'],
            'habitat.*' => [Rule::in(['g', 'l', 'm', 'p', 'h', 'u', 'w', 'd'])],
            'spore_print' => ['required', 'array'],
            'spore_print.*' => [Rule::in(['n', 'b', 'g', 'r', 'p', 'u', 'e', 'w', 'y', 'l', 'o', 'k', 'f', '?'])],
            'cap_size_min' => ['required', 'max:99', 'min:0'],
            'cap_size_max' => ['required', 'max:99', 'min:0', 'gte:cap_size_min'],
            'capshape' => ['required', 'array'],
            'capshape.*' => [Rule::in(collect(getcapShape())->keys()->all())],
            'capsurface' => ['required', 'array'],
            'capsurface.*' => [Rule::in(collect(getcapSurface())->keys()->all())],
            'cap_color' => ['required', 'array'],
            'cap_color.*' => [Rule::in(collect(getAvailableColors())->keys()->all())],
            'gill_attachment' => ['required', 'array'],
            'gill_attachment.*' => [Rule::in(collect(getgillAttachment())->keys()->all())],
            'gill_spacing' => ['required', 'array'],
            'gill_spacing.*' => ['required', Rule::in(collect(getgillSpacing())->keys()->all())],
            'gill_color' => ['required', 'array'],
            'gill_color.*' => [Rule::in(collect(getAvailableColors())->keys()->all())],
            'has_ring' => ['nullable', Rule::in(['0', '1'])],
            'ring_type' => ['required', 'array'],
            'ring_type.*' => [Rule::in(collect(getringType())->keys()->all())],
            'ring_color' => ['required', 'array'],
            'ring_color.*' => [Rule::in(collect(getAvailableColors())->keys()->all())],
            'stem_height_min' => ['required', 'max:99', 'min:0'],
            'stem_height_max' => ['required', 'max:99', 'min:0', 'gte:stem_height_min'],
            'stem_width_min' => ['required', 'max:99', 'min:0'],
            'stem_width_max' => ['required', 'max:99', 'min:0', 'gte:stem_width_min'],
            'stem_root' => ['required', 'array'],
            'stem_root.*' => [Rule::in(collect(getstemRoot())->keys()->all())],
            'stem_surface' => ['required', 'array'],
            'stem_surface.*' => [Rule::in(collect(getcapSurface())->keys()->all())],
            'stem_color' => ['required', 'array'],
            'stem_color.*' => [Rule::in(collect(getAvailableColors())->keys()->all())],
            'veil_type' => ['required', Rule::in(collect(getveilType())->keys()->all())],
            'veil_color' => ['required', 'array'],
            'veil_color.*' => [Rule::in(collect(getAvailableColors())->keys()->all())],

        ]);
        return $validateData;
    }
    public function store(Request $request)
    {
        // dump($request);
        include_once app_path('Helpers/commonlists.php');

        $validateData = $this->validate($request);
        $mushroom = Mushroom::create([
            "name" => $validateData['name'],
            "image_link" => $validateData['image_link'],
            "wikipedia_link" => $validateData['wikipedia_link'],
            "genus_name" => $validateData['genus_name'],
            "specific_name" => $validateData['specific_name'],
            "book_name" => $validateData['genus_name'] . " " . $validateData['specific_name'],
            "edibility" => $validateData['edibility'],
            "edibility_notes" => $validateData['edibility_notes'],
            "poisonous" => $validateData['edibility'],
            "has_bruises" => $validateData['has_bruises'],
            "spore_print" => $validateData['spore_print'],
            "habitat" => $validateData['habitat'],
            "season" => $validateData['season'],
            "enrichable" => 0
        ]);

        $cap = $mushroom->cap()->create([
            "cap_size" => [$validateData['cap_size_min'], $validateData['cap_size_max']],
            'cap_shape' => $validateData['capshape'],
            'cap_suriace' => $validateData['capsurface'],
            'cap_color' => $validateData['cap_color'],
            'name' => $validateData['name'],
        ]);
        $gill = $mushroom->gill()->create([
            'name' => $validateData['name'],
            "gill_attachment" => $validateData['gill_attachment'],
            "gill_spacing" => $validateData['gill_spacing'],
            "gill_color" => $validateData['gill_color']
        ]);
        $ring = $mushroom->ring()->create([
            'name' => $validateData['name'],
            "has_ring" => $validateData['has_ring'],
            "ring_type" => $validateData['ring_type'],
            "ring_color" => $validateData['ring_color']
        ]);
        $stem = $mushroom->stem()->create([
            'name' => $validateData['name'],
            "stem_height" => [$validateData['stem_height_min'], $validateData['stem_height_max']],
            "stem_width" => [$validateData['stem_width_min'], $validateData['stem_width_max']],
            "stem_surface" => $validateData['stem_surface'],
            "stem_root" => $validateData['stem_root'],
            "stem_color" => $validateData['stem_color']
        ]);
        $veil = $mushroom->veil()->create([
            'name' => $validateData['name'],
            "veil_type" => $validateData['veil_type'],
            "veil_color" => $validateData['veil_color'],
        ]);

        // $mushroom->cap()->save($cap);
        $cap->save();
        $gill->save();
        $ring->save();
        $stem->save();
        $veil->save();
        $mushroom->save();
        return redirect()->route('mushrooms.info', $mushroom->slug)->with('success', 'Mushroom created successfully.');
        // add alarm later
    }
    public function update(Request $request, Mushroom $mushroom)
    {
        // dump($request);
        include_once app_path('Helpers/commonlists.php');

        $validateData = $this->validate($request);
        // Mushroom::where('id', $Mushroom->id)->update($validateData);

        Mushroom::where('id', $mushroom->id)->update([
            "name" => $validateData['name'],
            "image_link" => $validateData['image_link'],
            "wikipedia_link" => $validateData['wikipedia_link'],
            "genus_name" => $validateData['genus_name'],
            "specific_name" => $validateData['specific_name'],
            "book_name" => $validateData['genus_name'] . " " . $validateData['specific_name'],
            "edibility" => $validateData['edibility'],
            "edibility_notes" => $validateData['edibility_notes'],
            "poisonous" => $validateData['edibility'],
            "has_bruises" => $validateData['has_bruises'],
            "spore_print" => $validateData['spore_print'],
            "habitat" => $validateData['habitat'],
            "season" => $validateData['season'],
            "enrichable" => 0
        ]);
        Cap::where('mushroom_id', $mushroom->id)->update(
            [
                "cap_size" => [$validateData['cap_size_min'], $validateData['cap_size_max']],
                'cap_shape' => $validateData['capshape'],
                'cap_suriace' => $validateData['capsurface'],
                'cap_color' => $validateData['cap_color'],
                'name' => $validateData['name'],
            ]
        );

        Gill::where('mushroom_id', $mushroom->id)->update([
            'name' => $validateData['name'],
            "gill_attachment" => $validateData['gill_attachment'],
            "gill_spacing" => $validateData['gill_spacing'],
            "gill_color" => $validateData['gill_color']
        ]);
        Ring::where('mushroom_id', $mushroom->id)->update([
            'name' => $validateData['name'],
            "has_ring" => $validateData['has_ring'],
            "ring_type" => $validateData['ring_type'],
            "ring_color" => $validateData['ring_color']
        ]);
        Stem::where('mushroom_id', $mushroom->id)->update([
            'name' => $validateData['name'],
            "stem_height" => [$validateData['stem_height_min'], $validateData['stem_height_max']],
            "stem_width" => [$validateData['stem_width_min'], $validateData['stem_width_max']],
            "stem_surface" => $validateData['stem_surface'],
            "stem_root" => $validateData['stem_root'],
            "stem_color" => $validateData['stem_color']
        ]);
        Veil::where('mushroom_id', $mushroom->id)->update([
            'name' => $validateData['name'],
            "veil_type" => $validateData['veil_type'],
            "veil_color" => $validateData['veil_color'],
        ]);
        return redirect(route('mushrooms.info', $mushroom->slug))
            ->with('pesan', "Update data {$mushroom['name']} successful!");

    }
    public function destroy(Mushroom $mushroom)
    {
        $mushroom->delete();
        return redirect(route('mushrooms.index', $mushroom->slug))
            ->with('pesan', "Successfully erased {$mushroom['name']}!");
    }


    public function info($slug)
    {
        $mushroom = Mushroom::all()->first(fn(Mushroom $m) => $m->slug === $slug);
        abort_if($mushroom === null, 404);
        // $capshape=include('C:\xampp\htdocs\mushrooms\database\data\label_maps.php');
        // include(app_path() . '\Helpers\commonlists.php');
        include_once app_path('Helpers/commonlists.php');

        #load from cap
        return view(
            'mushrooms.info',
            [
                'mushroom' => $mushroom,
                'capshape' => getcapShape(),
                'capsurface' => getcapSurface(),
                'available_colors' => getAvailableColors(),
                'gillA' => getgillAttachment(),
                'gillSpacing' => getgillSpacing(),
                'stemRoot' => getstemRoot(),
                'ringType' => getringType(),
                'veilType' => getveilType(),
                'habitats' => gethabitats()
            ]
        );
    }
}
