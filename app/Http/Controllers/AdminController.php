<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Income;
use App\Models\Expense;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers    = User::where('role', 'user')->count();
        $totalAdmins   = User::where('role', 'admin')->count();
        $totalIncomes  = Income::count();
        $totalExpenses = Expense::count();
        $minWage       = SystemSetting::where('setting_key', 'min_wage')->value('setting_value') ?? '4806.00';
        $recentUsers   = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalIncomes',
            'totalExpenses',
            'minWage',
            'recentUsers'
        ));
    }

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'ilike', '%' . $request->search . '%')
                    ->orWhere('email', 'ilike', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.users', compact('users'));
    }

    public function editUser(User $user)
    {
        return view('admin.users_edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'     => 'required|in:user,admin',
            'address'  => 'nullable|string|max:500',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Aktualizujemy pola objęte $fillable przez update()
        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'address' => $request->address,
        ]);

        // Rola i hasło są poza $fillable
        // tak samo jak przy rejestracji. To celowa ochrona przed Mass Assignment.
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password_hash = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users')->with('success', 'Dane użytkownika zostały zaktualizowane.');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Nie możesz usunąć własnego konta.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'Użytkownik został usunięty.');
    }

    public function settings()
    {
        $settings = SystemSetting::all()->keyBy('setting_key');
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'min_wage'                => 'required|numeric|min:1',
            'income_limit_multiplier' => 'required|numeric|min:0.01|max:10',
            'limit_period'            => 'required|in:month,quarter,year',
        ]);

        SystemSetting::where('setting_key', 'min_wage')
            ->update(['setting_value' => $request->min_wage]);

        SystemSetting::where('setting_key', 'income_limit_multiplier')
            ->update(['setting_value' => $request->income_limit_multiplier]);

        SystemSetting::where('setting_key', 'limit_period')
            ->update(['setting_value' => $request->limit_period]);

        return redirect()->route('admin.settings')->with('success', 'Ustawienia zostały zaktualizowane. Zmiany natychmiast wpływają na kalkulacje wszystkich użytkowników.');
    }

    public function stats()
    {
        // Łączne przychody w systemie pogrupowane po miesiącach (bieżący rok)
        $monthlyIncomes = \App\Models\Income::selectRaw('EXTRACT(MONTH FROM sale_date) as month, SUM(total_amount) as sum')
            ->whereYear('sale_date', now()->year)
            ->groupBy('month')
            ->pluck('sum', 'month')
            ->toArray();

        $monthlyData = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyData[$i] = $monthlyIncomes[$i] ?? 0;
        }

        // Top 5 kategorii przychodów w całym systemie
        $topCategories = \App\Models\Category::withCount('incomes')
            ->where('type', 'income')
            ->orderByDesc('incomes_count')
            ->take(5)
            ->get();

        // Łączne kwoty per użytkownik (ranking)
        $userRanking = \App\Models\User::where('role', 'user')
            ->withSum('incomes', 'total_amount')
            ->withSum('expenses', 'amount')
            ->orderByRaw('incomes_sum_total_amount DESC NULLS LAST')
            ->take(10)
            ->get();

        $totalSystemIncomes  = \App\Models\Income::sum('total_amount');
        $totalSystemExpenses = \App\Models\Expense::sum('amount');
        $userCount = User::where('role', 'user')->count();
        $avgIncomePerUser = $userCount > 0 ? $totalSystemIncomes / $userCount : 0;

        return view('admin.stats', compact(
            'monthlyData',
            'topCategories',
            'userRanking',
            'totalSystemIncomes',
            'totalSystemExpenses',
            'avgIncomePerUser'
        ));
    }
}
