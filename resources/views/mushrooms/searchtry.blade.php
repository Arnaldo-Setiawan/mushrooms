<form class="container-fluid py-3" action="{{ route('mushrooms.search') }}" method="GET">
    <div class="row g-3 align-items-end">
        <div class="col-12 col-md-4">
            <label class="form-label" for="searchName">Name or genus</label>
            <input
                class="form-control"
                id="searchName"
                name="searchName"
                type="search"
                value="{{ request('searchName') }}"
                placeholder="e.g. Amanita"
            >
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label" for="searchEdible">Edibility</label>
            <select class="form-select" id="searchEdible" name="searchEdible">
                <option value="">Any</option>
                <option value="e" @selected(request('searchEdible') === 'e')>Edible</option>
                <option value="i" @selected(request('searchEdible') === 'i')>Inedible</option>
                <option value="p" @selected(request('searchEdible') === 'p')>Poisonous</option>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label" for="searchBruise">Bruises</label>
            <select class="form-select" id="searchBruise" name="searchBruise">
                <option value="">Any</option>
                <option value="1" @selected(request('searchBruise') === '1')>Yes</option>
                <option value="0" @selected(request('searchBruise') === '0')>No</option>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label" for="searchSeason">Season</label>
            <select class="form-select" id="searchSeason" name="searchSeason">
                <option value="">Any</option>
                <option value="s" @selected(request('searchSeason') === 's')>Spring</option>
                <option value="u" @selected(request('searchSeason') === 'u')>Summer</option>
                <option value="a" @selected(request('searchSeason') === 'a')>Autumn</option>
                <option value="w" @selected(request('searchSeason') === 'w')>Winter</option>
            </select>
        </div>

        <div class="col-6 col-md-2">
            <label class="form-label" for="searchHabitat">Habitat</label>
            <select class="form-select" id="searchHabitat" name="searchHabitat">
                <option value="">Any</option>
                <option value="g" @selected(request('searchHabitat') === 'g')>Grasses</option>
                <option value="l" @selected(request('searchHabitat') === 'l')>Leaves</option>
                <option value="m" @selected(request('searchHabitat') === 'm')>Meadows</option>
                <option value="p" @selected(request('searchHabitat') === 'p')>Paths</option>
                <option value="h" @selected(request('searchHabitat') === 'h')>Heaths</option>
                <option value="u" @selected(request('searchHabitat') === 'u')>Urban</option>
                <option value="w" @selected(request('searchHabitat') === 'w')>Waste</option>
                <option value="d" @selected(request('searchHabitat') === 'd')>Woods</option>
            </select>
        </div>

        <div class="col-6 col-md-3">
            <label class="form-label" for="searchSporePrintColor">Spore print color</label>
            <select class="form-select" id="searchSporePrintColor" name="searchSporePrintColor">
                <option value="">Any</option>
                <option value="n" @selected(request('searchSporePrintColor') === 'n')>Brown</option>
                <option value="b" @selected(request('searchSporePrintColor') === 'b')>Buff</option>
                <option value="g" @selected(request('searchSporePrintColor') === 'g')>Gray</option>
                <option value="r" @selected(request('searchSporePrintColor') === 'r')>Green</option>
                <option value="p" @selected(request('searchSporePrintColor') === 'p')>Pink</option>
                <option value="u" @selected(request('searchSporePrintColor') === 'u')>Purple</option>
                <option value="e" @selected(request('searchSporePrintColor') === 'e')>Red</option>
                <option value="w" @selected(request('searchSporePrintColor') === 'w')>White</option>
                <option value="y" @selected(request('searchSporePrintColor') === 'y')>Yellow</option>
                <option value="l" @selected(request('searchSporePrintColor') === 'l')>Blue</option>
                <option value="o" @selected(request('searchSporePrintColor') === 'o')>Orange</option>
                <option value="k" @selected(request('searchSporePrintColor') === 'k')>Black</option>
                <option value="f" @selected(request('searchSporePrintColor') === 'f')>None</option>
                <option value="?" @selected(request('searchSporePrintColor') === '?')>Unknown</option>
            </select>
        </div>

        <div class="col-12 col-md-auto d-flex gap-2">
            <button class="btn" type="submit" style="background-color: #cea36f">Apply filters</button>
            <a class="btn btn-outline-secondary" href="{{ route('mushrooms.index') }}">Clear</a>
        </div>
    </div>
</form>
