<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Services\WorkloadCalculator;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WorkloadController extends Controller
{
    public function show(Group $group, WorkloadCalculator $calculator): View
    {
        Gate::authorize('view', $group);

        $members = $calculator->forGroup($group);
        $lightest = collect($members)->sortBy('percent')->first()['name'] ?? null;

        return view('groups.workload', compact('group', 'members', 'lightest'));
    }
}