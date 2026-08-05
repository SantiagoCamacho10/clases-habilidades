<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(): View
    {
        $activities = Activity::withCount('schedules', 'reservations')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.activities.index', compact('activities'));
    }

    public function create(): View
    {
        return view('admin.activities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Activity::create($this->validated($request));

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Actividad creada exitosamente.');
    }

    public function edit(Activity $activity): View
    {
        return view('admin.activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $activity->update($this->validated($request));

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Actividad actualizada exitosamente.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->delete();

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Actividad eliminada exitosamente.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:480'],
            'price' => ['required', 'numeric', 'min:0'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
