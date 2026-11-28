<?php

namespace App\Http\Controllers;

use App\Models\WorkEntryComment;
use Illuminate\Http\Request;
use App\Models\WorkEntry;
use App\Models\User;

class WorkEntryCommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, WorkEntry $workEntry)
{
    $user = auth()->user();

    abort_unless(
        $user->hasRole([
            User::ROLE_ADMIN,
            User::ROLE_SUPERVISOR,
        ]) || (int) $workEntry->user_id === (int) $user->id,
        403
    );

   $validated = $request->validate(
    [
        'content' => ['required', 'string', 'max:2000'],
    ],
    [
        'content.required' => 'Wpisz treść komentarza.',
        'content.string' => 'Treść komentarza musi być tekstem.',
        'content.max' => 'Komentarz nie może być dłuższy niż 2000 znaków.',
    ]
);

    $workEntry->comments()->create([
        'user_id' => $user->id,
        'content' => $validated['content'],
    ]);

    return redirect()->back()->with(
        'success',
        'Komentarz został dodany.'
    );
}

    /**
     * Display the specified resource.
     */
    public function show(WorkEntryComment $workEntryComment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WorkEntryComment $workEntryComment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WorkEntryComment $workEntryComment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkEntryComment $workEntryComment)
    {
        //
    }
}
