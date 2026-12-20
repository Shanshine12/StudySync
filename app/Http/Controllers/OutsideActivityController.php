<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOutsideActivityRequest;
use App\Models\OutsideActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OutsideActivityController extends Controller
{
    public function index(Request $request): View
    {
        return view('activities.index', [
            'activities' => $request->user()->outsideActivities()->orderBy('start_date')->get(),
        ]);
    }

    public function store(StoreOutsideActivityRequest $request): RedirectResponse
    {
        $request->user()->outsideActivities()->create($request->validated());

        return redirect()->route('activities.index')->with('status', __('Kegiatan berhasil ditambahkan.'));
    }

    public function destroy(OutsideActivity $activity): RedirectResponse
    {
        Gate::authorize('delete', $activity);

        $activity->delete();

        return redirect()->route('activities.index')->with('status', __('Kegiatan berhasil dihapus.'));
    }
}