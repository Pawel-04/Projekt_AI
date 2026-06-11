<?php

namespace App\Http\Controllers;

use App\Models\Contractor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StoreContractorRequest;

class ContractorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $contractors = Contractor::where('user_id', Auth::id())
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'ilike', '%' . $search . '%')
                        ->orWhere('tax_id', 'ilike', '%' . $search . '%')
                        ->orWhere('email', 'ilike', '%' . $search . '%');
                });
            })
            ->orderBy('full_name')
            ->paginate(10);

        return view('contractors.index', compact('contractors'));
    }

    public function create()
    {
        return view('contractors.create');
    }

    public function store(StoreContractorRequest $request)
    {
        Contractor::create([
            'user_id'   => Auth::id(),
            'full_name' => $request->full_name,
            'tax_id'    => $request->tax_id,
            'address'   => $request->address,
            'phone'     => $request->phone,
            'email'     => $request->email,
        ]);

        $from = $request->input('from');

        if ($from === 'income') {
            return redirect()->route('incomes.create')->with('success', 'Kontrahent dodany. Możesz kontynuować wprowadzanie przychodu.');
        } elseif ($from === 'expense') {
            return redirect()->route('expenses.create')->with('success', 'Kontrahent dodany. Możesz kontynuować wprowadzanie kosztu.');
        }

        return redirect()->route('contractors.index')->with('success', 'Kontrahent został dodany pomyślnie!');
    }

    public function show(Contractor $contractor)
    {
        Gate::authorize('view', $contractor);
        return view('contractors.show', compact('contractor'));
    }

    public function edit(Contractor $contractor)
    {
        Gate::authorize('update', $contractor);
        return view('contractors.edit', compact('contractor'));
    }

    public function update(StoreContractorRequest $request, Contractor $contractor)
    {
        Gate::authorize('update', $contractor);

        $contractor->update($request->only([
            'full_name',
            'tax_id',
            'address',
            'email',
            'phone',
        ]));

        return redirect()->route('contractors.index')->with('success', 'Dane kontrahenta zostały zaktualizowane.');
    }

    public function destroy(Contractor $contractor)
    {
        Gate::authorize('delete', $contractor);
        $contractor->delete();
        return redirect()->route('contractors.index')->with('success', 'Kontrahent został usunięty z bazy.');
    }
}
