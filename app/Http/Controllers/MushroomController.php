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

    #return attributes

    public function info($slug)
    {
        $mushroom = Mushroom::all()->first(fn (Mushroom $m) => $m->slug === $slug);
        abort_if($mushroom === null, 404);
        // $capshape=include('C:\xampp\htdocs\mushrooms\database\data\label_maps.php');

        $capshape = [
            'b' => 'bell',
            'c' => 'conical',
            'x' => 'convex',
            'f' => 'flat',
            's' => 'sunken',
            'p' => 'spherical',
            'o' => 'others',
            'd'=> 'depressed',
            '?'=>'indeterminate',
            'e'=>'elongated',
            'r'=>'branching'

        ];
        $capsurface = [
            'f'=>'none',
            'i' => 'fibrous',
            'g' => 'grooves',
            'y' => 'scaly',
            's' => "smooth",
            'd' => 'dry',
            'h' => "shiny",
            'l' => "leathery",
            'k' => 'silky',
            't' => 'sticky',
            'w' => 'wrinkled',
            'e' => 'fleshy',
            '?'=>'indeterminate'
        ];
        $available_colors = [
            'n' => 'brown',
            'b' => 'buff',
            "g" => 'gray',
            'r' => 'green',
            'p' => 'pink',
            'u' => 'purple',
            'e' => 'red',
            'w' => 'white',
            'y' => 'yellow',
            'l' => 'blue',
            'o' => 'orange',
            'k' => 'black',
            'f'=>'none',
            '?'=>'indeterminate'
        ];
        $gillAttachment=[
            'a' => 'adnate',
            'x'=>'adnexed',
            'd'=>'decurrent',
            'e'=> 'free',
            's'=>'sinuate',
            'p'=>'pores',
            'f'=>'none',
            '?'=>'unknown'
        ];
        $gillSpacing=[
            'c'=>'close',
            'd'=>'distant',
            '?'=>'indeterminate',
            'f'=>'No gills'
        ];

        $stemRoot=[
            'b'=>'bulbous',
            's'=>'swollen',
            'c'=>'club',
            'u'=>'cup',
            'e'=>'equal',
            'z'=>'rhizomorphs',
            'r'=>'rooted',
            '?'=>'indeterminate',
            'f'=>'indeterminate'
        ];
        $ringType=[
            'c'=>'cobwebby',
            'e'=>'evanescent',
            'r'=>'flaring',
            'g'=>'grooved',
            'l'=>'large',
            'p'=>'pendant',
            's'=>'sheathing',
            'z'=>'zone',
            'y'=>'scaly',
            'm'=>'movable',
            'n'=>'none',
            '?'=>'unknown',
            'f'=>'indeterminate'
        ];
        $veilType=[
        'u'=>'universal',
        'p'=>'partial',
        '?'=>'indeterminate'
        ];

        $habitats=[
            'g'=>'grasses',
            'l'=>'leaves',
            'm'=>'meadows',
            'p'=>'paths',
            'h'=>'heaths',
            'u'=>'urban',
            'w'=>'waste',
            'd'=>'woods',
            '?'=> 'indeterminate'
        ];

        #load from cap
        return view(
            'mushrooms.info',
            [
                'mushroom' => $mushroom,
                'capshape' => $capshape,
                'capsurface' => $capsurface,
                'available_colors'=>$available_colors,
                'gillA'=>$gillAttachment,
                'gillSpacing'=>$gillSpacing,
                'stemRoot'=>$stemRoot,
                'ringType'=>$ringType,
                'veilType'=>$veilType,
                'habitats'=>$habitats
            ]
        );
    }
}
