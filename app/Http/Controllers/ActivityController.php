<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $activities = Activity::query()
            ->when($request->filled('state'), fn ($query) => $query->where('state', $request->string('state')))
            ->when($request->filled('city'), fn ($query) => $query->where('city', $request->string('city')))
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $states = Activity::query()->distinct()->orderBy('state')->pluck('state');
        $cities = Activity::query()
            ->when($request->filled('state'), fn ($query) => $query->where('state', $request->string('state')))
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('activities.index', compact('activities', 'states', 'cities'));
    }

    public function show(Activity $activity): View
    {
        $activity->load(['schedules' => function ($query) {
            $query->where('is_available', true)
                ->where('start_at', '>', now())
                ->orderBy('start_at');
        }]);

        return view('activities.show', compact('activity'));
    }
}
