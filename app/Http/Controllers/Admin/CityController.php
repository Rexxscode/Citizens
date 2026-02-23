
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Models\City;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::with(['owner', 'projects'])
            ->withCount(['projects', 'activeProjects'])
            ->paginate(10);

        return Inertia::render('Admin/Cities/Index', [
            'cities' => $cities,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Cities/Create');
    }

    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return redirect()->route('admin.cities.index')
            ->with('success', 'Kota berhasil dibuat');
    }

    public function show(City $city)
    {
        $city->load(['owner', 'projects.manager', 'projects.tasks']);

        return Inertia::render('Admin/Cities/Show', [
            'city' => $city,
        ]);
    }

    public function edit(City $city)
    {
        return Inertia::render('Admin/Cities/Edit', [
            'city' => $city,
        ]);
    }

    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return redirect()->route('admin.cities.index')
            ->with('success', 'Kota berhasil diperbarui');
    }

    public function destroy(City $city)
    {
        $city->delete();

        return redirect()->route('admin.cities.index')
            ->with('success', 'Kota berhasil dihapus');
    }
}
