<?php

namespace App\Http\Controllers;

use App\Models\Mushroom;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MushroomController extends Controller
{
    //
    public function index()
    {
        $mushrooms = Mushroom::all();
        return view('mushrooms.index', ['mushrooms' => $mushrooms]);
    }
    public function search(Request $request)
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
                    $query->where('name', 'like', '%' . $searchName . '%')
                        ->orWhere('genus_name', 'like', '%' . $searchName . '%');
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

    public function filter(Request $request)
    {
        $search = $request->input('search');
        print ($request->getContent());
        $results = Mushroom::where('name', 'like', '%' . $search . '%')->
            orWhere('book_name', 'like', '%' . $search . '%')->get();
        return view('mushrooms.index', ['mushrooms' => $results]);
    }

    #create
    public function create()
    {
        include(app_path() . '\Helpers\commonlists.php');
        return view(
            'mushrooms.createform',
            [
                'capshape' => getcapShape(),
                'capsurface' => getcapSurface(),
                'available_colors' => getAvailableColors(),
                'gillA' => getgillAttachment(),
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
    public function processForm(Request $request)
    {
        dump($request);
        include(app_path() . '\Helpers\commonlists.php');

        $validateData = $request->validate([
            'name' => ['required', 'string','alpha', 'max:100'],
            'image_link' => ['required', 'string', 'max:200'],
            'wikipedia_link' => ['required', 'string', 'max:200'],
            'genus_name' => ['required', 'string','alpha', 'max:100'],
            'specific_name' => ['required', 'string','alpha', 'max:100'],
            'edibility' => ['required', Rule::in(['e', 'i', 'p'])],
            'edibility_notes' => ['required', 'string', 'max:100'],
            'has_bruises' => ['nullable', Rule::in(['0', '1'])],
            'season' => ['required','array'],
            'season.*' => [Rule::in(['s', 'u', 'a', 'w'])],
            'habitat' => ['required','array'],
            'habitat.*' => [Rule::in(['g', 'l', 'm', 'p', 'h', 'u', 'w', 'd'])],
            'spore_print' => ['required','array'],
            'spore_print.*' => [Rule::in(['n', 'b', 'g', 'r', 'p', 'u', 'e', 'w', 'y', 'l', 'o', 'k', 'f', '?'])],
        ]);
        dump($validateData);

    }

    public function info($slug)
    {
        $mushroom = Mushroom::all()->first(fn(Mushroom $m) => $m->slug === $slug);
        abort_if($mushroom === null, 404);
        // $capshape=include('C:\xampp\htdocs\mushrooms\database\data\label_maps.php');
        include(app_path() . '\Helpers\commonlists.php');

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
