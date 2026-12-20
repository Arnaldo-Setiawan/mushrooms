<?php

namespace App\Http\Controllers;

use App\Models\Mushroom;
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

    public function create(): View
    {
        return view('mushrooms.createform', $this->formOptions() + ['mushroom' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedMushroomData($request);
        $data['book_name'] = $data['name'];
        $data['poisonous'] = $data['edibility'] === 'p' ? 'p' : 'n';
        $data['enrichable'] = false;

        $mushroom = Mushroom::create($data);

        return redirect()->route('mushrooms.info', $mushroom->id)
            ->with('success', 'Mushroom created successfully.');
    }

    public function edit(Mushroom $mushroom): View
    {
        return view('mushrooms.createform', $this->formOptions() + ['mushroom' => $mushroom]);
    }

    public function update(Request $request, Mushroom $mushroom): RedirectResponse
    {
        $data = $this->validatedMushroomData($request);
        $data['book_name'] = $data['name'];
        $data['poisonous'] = $data['edibility'] === 'p' ? 'p' : 'n';
        $mushroom->update($data);

        return redirect()->route('mushrooms.info', $mushroom->id)
            ->with('success', 'Mushroom updated successfully.');
    }

    public function destroy(Mushroom $mushroom): RedirectResponse
    {
        $mushroom->delete();

        return redirect()->route('mushrooms.index')
            ->with('success', 'Mushroom deleted successfully.');
    }

    public function info(int $id): View
    {
        $mushroom = Mushroom::findOrFail($id);
        require_once app_path('Helpers/commonlists.php');

        return view('mushrooms.info', [
            'mushroom' => $mushroom,
            'capshape' => getcapShape(),
            'capsurface' => getcapSurface(),
            'available_colors' => getAvailableColors(),
            'gillA' => getgillAttachment(),
            'gillSpacing' => getgillSpacing(),
            'stemRoot' => getstemRoot(),
            'ringType' => getringType(),
            'veilType' => getveilType(),
            'habitats' => gethabitats(),
        ]);
    }

    private function validatedMushroomData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'image_link' => ['required', 'string', 'max:200'],
            'wikipedia_link' => ['required', 'string', 'max:2000'],
            'genus_name' => ['required', 'string', 'max:100'],
            'specific_name' => ['required', 'string', 'max:100'],
            'edibility' => ['required', Rule::in(['e', 'i', 'p'])],
            'edibility_notes' => ['required', 'string', 'max:1000'],
            'has_bruises' => ['required', 'boolean'],
            'season' => ['required', 'array', 'min:1'],
            'season.*' => [Rule::in(['s', 'u', 'a', 'w'])],
            'habitat' => ['required', 'array', 'min:1'],
            'habitat.*' => [Rule::in(['g', 'l', 'm', 'p', 'h', 'u', 'w', 'd', '?'])],
            'spore_print' => ['required', 'array', 'min:1'],
            'spore_print.*' => [Rule::in(['n', 'b', 'g', 'r', 'p', 'u', 'e', 'w', 'y', 'l', 'o', 'k', 'f', '?'])],
        ]);
    }

    private function formOptions(): array
    {
        require_once app_path('Helpers/commonlists.php');

        return [
            'available_colors' => getAvailableColors(),
            'habitats' => gethabitats(),
            'seasons' => getSeasons(),
            'edibilities' => getEdibility(),
        ];
    }
}
