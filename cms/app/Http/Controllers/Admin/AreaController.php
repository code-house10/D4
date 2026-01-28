<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AreaController extends Controller
{
    /**
     * Display a listing of areas.
     */
    public function index(Request $request)
    {
        $query = Area::with('service')->latest();

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        $areas = $query->paginate(15);
        $services = Service::ordered()->get();

        return view('admin.areas.index', compact('areas', 'services'));
    }

    /**
     * Show the form for creating a new area.
     */
    public function create()
    {
        $services = Service::ordered()->get();

        return view('admin.areas.create', compact('services'));
    }

    /**
     * Store a newly created area.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:areas',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string|max:255',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);
        $validated['is_published'] = $request->boolean('is_published');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Area::create($validated);

        return redirect()
            ->route('admin.areas.index')
            ->with('success', 'تم إنشاء المنطقة بنجاح');
    }

    /**
     * Display the specified area.
     */
    public function show(Area $area)
    {
        return view('admin.areas.show', compact('area'));
    }

    /**
     * Show the form for editing the specified area.
     */
    public function edit(Area $area)
    {
        $services = Service::ordered()->get();

        return view('admin.areas.edit', compact('area', 'services'));
    }

    /**
     * Update the specified area.
     */
    public function update(Request $request, Area $area)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:areas,slug,' . $area->id,
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string|max:255',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);
        $validated['is_published'] = $request->boolean('is_published');

        $area->update($validated);

        return redirect()
            ->route('admin.areas.index')
            ->with('success', 'تم تحديث المنطقة بنجاح');
    }

    /**
     * Remove the specified area.
     */
    public function destroy(Area $area)
    {
        $area->delete();

        return redirect()
            ->route('admin.areas.index')
            ->with('success', 'تم حذف المنطقة بنجاح');
    }
}
