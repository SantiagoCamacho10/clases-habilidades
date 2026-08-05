<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Activity $activity): View
    {
        $schedules = $activity->schedules()->orderBy('start_at')->paginate(10);

        return view('admin.schedules.index', compact('activity', 'schedules'));
    }

    public function create(Activity $activity): View
    {
        return view('admin.schedules.create', compact('activity'));
    }

    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $validated = $this->validated($request, $activity);
        $activity->schedules()->create($validated);

        return redirect()
            ->route('admin.activities.schedules.index', $activity)
            ->with('success', 'Horario creado exitosamente.');
    }

    public function edit(Activity $activity, Schedule $schedule): View
    {
        abort_unless($schedule->activity_id === $activity->id, 404);

        return view('admin.schedules.edit', compact('activity', 'schedule'));
    }

    public function update(Request $request, Activity $activity, Schedule $schedule): RedirectResponse
    {
        abort_unless($schedule->activity_id === $activity->id, 404);

        $schedule->update($this->validated($request, $activity));

        return redirect()
            ->route('admin.activities.schedules.index', $activity)
            ->with('success', 'Horario actualizado exitosamente.');
    }

    public function destroy(Activity $activity, Schedule $schedule): RedirectResponse
    {
        abort_unless($schedule->activity_id === $activity->id, 404);

        $schedule->delete();

        return redirect()
            ->route('admin.activities.schedules.index', $activity)
            ->with('success', 'Horario eliminado exitosamente.');
    }

    private function validated(Request $request, Activity $activity): array
    {
        $validated = $request->validate([
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'is_available' => ['sometimes', 'boolean'],
        ]);

        $validated['is_available'] = $request->boolean('is_available');

        return $validated;
    }
}
