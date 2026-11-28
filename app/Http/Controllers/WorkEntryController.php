<?php

namespace App\Http\Controllers;

use App\Models\WorkEntry;
use Illuminate\Http\Request;
use App\Http\Requests\WorkEntryRequest;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use App\Models\User;

class WorkEntryController extends Controller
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
    public function create(Request $request, User $user) : RedirectResponse
    {
        $validated = $request->validate([
            'user_name' => ['required', 'string'],
            'work_date' => ['required', 'date'],
            'hours' => ['required', 'decimal:0,2', 'min:1', 'max:8']
        ]);
        $user_name = $validated['user_name'];

        $worker = User::query()
            ->select('id')
            ->when($user_name !== '', function ($query) use ($user_name) {
                $query->where(function ($query) use ($user_name) {
                    $query->where('name', 'like', "%{$user_name}%");
                });
            })
            ->withQueryString();

        WorkEntry::create([
            'user_id' => $worker['id'],
            'work_date' => $validated['work_date'],
            'hours' => $validated['hours'],
            'created_by' => $user['user_id']
        ]);

        return redirect()
            ->route('registry_form')
            ->with('status', 'Użytkownik został utworzony.');
    }

    public function list() : View
    {
        return view('registry_form');


    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return; //;
    }

    /**
         protected $fillable = [
        'user_id',
        'work_date',
        'hours',
        'created_by',
    ];

    use HasFactory;
    
    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'hours' => 'decimal:2',
        ];
    }* Display the specified resource.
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
