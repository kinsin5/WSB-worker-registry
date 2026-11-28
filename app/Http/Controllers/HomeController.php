<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WorkEntry;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return Renderable
     */
    public function index(User $user)
    {
        return match (auth()->guard()->user()->role) {
            User::ROLE_ADMIN => redirect()->route('dashboard.admin'),
            User::ROLE_SUPERVISOR => redirect()->route('dashboard.supervisor'),
            User::ROLE_EMPLOYEE => redirect()->route('dashboard.employee'),
            default => abort(403, 'Nieprawidłowa rola użytkownika.'),
        };
    }

    /**
     * Administrator dashboard.
     */
    public function admin(Request $request): View
    {
        $search = $request->string('search')->trim()->value();

        $users = User::query()
            ->select('id', 'name', 'email', 'role', 'created_at')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return $this->dashboard(
            'Panel administratora',
            'Zarządzaj użytkownikami, rolami oraz ewidencją czasu pracy w firmie.',
            'fas fa-user-shield',
            $this->getUserCount(),
            $users
        );
    }

    /**
     * Supervisor dashboard.
     */
    public function supervisor(): View
    {
        $monthEntries = WorkEntry::query()
            ->whereYear('work_date', now()->year)
            ->whereMonth('work_date', now()->month);

        $latestEntries = WorkEntry::with([
            'employee:id,name',
            'creator:id,name',
        ])
            ->latest('work_date')
            ->limit(5)
            ->get();

        return view('adminLte.dashboard', [
            'dashboardTitle' => 'Panel przełożonego',
            'dashboardMessage' => 'Zarządzaj ewidencją czasu pracy i kontroluj godziny pracowników.',
            'dashboardIcon' => 'fas fa-user-clock',

            'userCount' => $this->getUserCount(),
            'users' => null,
            'roleLabel' => 'Przełożony',

            'employeeCount' => User::where('role', User::ROLE_EMPLOYEE)->count(),
            'supervisorCount' => User::where('role', User::ROLE_SUPERVISOR)->count(),
            'adminCount' => User::where('role', User::ROLE_ADMIN)->count(),

            'monthlyHours' => (clone $monthEntries)->sum('hours'),
            'monthlyEntriesCount' => (clone $monthEntries)->count(),

            'latestEntries' => $latestEntries,
        ]);
    }

    /**
     * Employee dashboard.
     */
    public function employee(): View
    {
        $userId = auth()->id();

        $monthEntries = WorkEntry::query()
            ->where('user_id', $userId)
            ->whereYear('work_date', now()->year)
            ->whereMonth('work_date', now()->month);

        $latestEntries = WorkEntry::with([
            'creator:id,name',
            'comments.author:id,name',
        ])
            ->where('user_id', $userId)
            ->orderByDesc('work_date')
            ->limit(5)
            ->get();

        return view('adminLte.dashboard', [
            'dashboardTitle' => 'Panel pracownika',
            'dashboardMessage' => 'Sprawdzaj swoją historię pracy, przepracowane godziny i komentarze.',
            'dashboardIcon' => 'fas fa-id-badge',

            'userCount' => $this->getUserCount(),
            'users' => null,
            'roleLabel' => 'Pracownik',

            'employeeCount' => User::where('role', User::ROLE_EMPLOYEE)->count(),
            'supervisorCount' => User::where('role', User::ROLE_SUPERVISOR)->count(),
            'adminCount' => User::where('role', User::ROLE_ADMIN)->count(),

            'monthlyHours' => (clone $monthEntries)->sum('hours'),
            'monthlyEntriesCount' => (clone $monthEntries)->count(),

            'latestEntries' => $latestEntries,
        ]);
    }

    /**
     * Shared dashboard data for administrator.
     */
    private function dashboard(
        string $title,
        string $message,
        string $icon,
        ?int $usercount = null,
        $users = null
    ): View {
        $monthEntries = WorkEntry::query()
            ->whereYear('work_date', now()->year)
            ->whereMonth('work_date', now()->month);

        $latestEntries = WorkEntry::with([
            'employee:id,name',
            'creator:id,name',
            'comments.author:id,name',
        ])
            ->latest('work_date')
            ->limit(5)
            ->get();

        return view('adminLte.dashboard', [
            'dashboardTitle' => $title,
            'dashboardMessage' => $message,
            'dashboardIcon' => $icon,

            'userCount' => $usercount ?? $this->getUserCount(),
            'users' => $users,

            'roleLabel' => match (auth()->guard()->user()->role) {
                User::ROLE_ADMIN => 'Administrator',
                User::ROLE_SUPERVISOR => 'Przełożony',
                default => 'Pracownik',
            },

            'employeeCount' => User::where('role', User::ROLE_EMPLOYEE)->count(),
            'supervisorCount' => User::where('role', User::ROLE_SUPERVISOR)->count(),
            'adminCount' => User::where('role', User::ROLE_ADMIN)->count(),

            'monthlyHours' => (clone $monthEntries)->sum('hours'),
            'monthlyEntriesCount' => (clone $monthEntries)->count(),

            'latestEntries' => $latestEntries,
        ]);
    }

    public function getUserCount(): int
    {
        return User::count();
    }

    public function return1(): int
    {
        return 1;
    }
}
