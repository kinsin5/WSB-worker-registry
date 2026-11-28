<?php

namespace App\Http\Controllers;

use App\Models\WorkEntry;
use Illuminate\Http\Request;
use App\Http\Requests\WorkEntryRequest;
use App\Models\User;
use Illuminate\View\View;

class WorkEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
{
    $user = auth()->user();

    $validated = $request->validate([
        'month' => ['nullable', 'date_format:Y-m'],
    ]);

    $selectedMonth = $validated['month'] ?? now()->format('Y-m');

    [$year, $month] = array_map(
        'intval',
        explode('-', $selectedMonth)
    );

    $entriesQuery = WorkEntry::with([
        'employee:id,name,email',
        'creator:id,name',
        'comments.author:id,name',
    ])
        ->whereYear('work_date', $year)
        ->whereMonth('work_date', $month);

    if (!$user->hasRole([
        User::ROLE_ADMIN,
        User::ROLE_SUPERVISOR,
    ])) {
        $entriesQuery->where('user_id', $user->id);
    }

    $entries = $entriesQuery
        ->orderByDesc('work_date')
        ->paginate(15)
        ->withQueryString();

    $monthlyHoursQuery = WorkEntry::query()
        ->whereYear('work_date', $year)
        ->whereMonth('work_date', $month);

    if (!$user->hasRole([
        User::ROLE_ADMIN,
        User::ROLE_SUPERVISOR,
    ])) {
        $monthlyHoursQuery->where('user_id', $user->id);
    }

    $monthlyHours = $monthlyHoursQuery->sum('hours');

    return view('work_entries.index', compact(
        'entries',
        'monthlyHours',
        'selectedMonth'
    ));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
{
    $employees = User::where('role', User::ROLE_EMPLOYEE)
        ->orderBy('name')
        ->get(['id', 'name', 'email']);

    return view('work_entries.create', compact('employees'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(WorkEntryRequest $request)
{
    $validated = $request->validated();

    WorkEntry::create([
        'user_id' => $validated['user_id'],
        'work_date' => $validated['work_date'],
        'hours' => $validated['hours'],
        'created_by' => auth()->id(),
    ]);

    return redirect()->back()->with(
        'success',
        'Godziny pracy zostały zapisane.'
    );
}

    /**
     * Display the specified resource.
     */
    public function show(WorkEntry $workEntry)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WorkEntry $workEntry)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WorkEntry $workEntry)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkEntry $workEntry)
    {
        //
    }
}
