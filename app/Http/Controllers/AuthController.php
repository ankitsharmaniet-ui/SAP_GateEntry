<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\GateEntry;
use Carbon\Carbon;

use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($request->login);

        $user = User::query()
            ->where('email', $login)
            ->orWhere('employee_id', $login)
            ->first();

        if (
            !$user ||
            !Hash::check($request->password, $user->password)
        ) {
            throw ValidationException::withMessages([
                'login' => 'Invalid login credentials.',
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'login' => 'Your account is inactive. Contact administrator.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function dashboard(Request $request)
    {
        $period = $request->get('period', 'today');

        $allowedPeriods = ['today', 'week', 'month', 'year'];

        if (!in_array($period, $allowedPeriods)) {
            $period = 'today';
        }

        $startDate = Carbon::today();
        $endDate = Carbon::today()->endOfDay();

        switch ($period) {
            case 'week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;

            case 'month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;

            case 'year':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                break;
        }

        // Incoming vehicles
        $incoming = GateEntry::whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Vehicles currently inside (entry date within selected period)
        $inside = GateEntry::whereNull('exit_date')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Vehicles exited during selected period
        $exited = GateEntry::whereNotNull('exit_date')
            ->whereBetween('exit_date', [$startDate, $endDate])
            ->count();

        // Pending out entries
        $pendingOut = GateEntry::where('movement_type', 'IN')
            ->whereNull('exit_date')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $stats = [
            'incoming'    => $incoming,
            'inside'      => $inside,
            'exited'      => $exited,
            'pending_out' => $pendingOut,
        ];

        return view('dashboard', compact('stats', 'period'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
