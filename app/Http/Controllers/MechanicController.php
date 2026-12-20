<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MechanicController extends Controller
{
    public function index(): View
    {
        $mechanics = Mechanic::latest()->paginate(10);

        return view('mechanics.index', compact('mechanics'));
    }

    public function create(): View
    {
        return view('mechanics.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'specialty' => ['nullable', 'string', 'max:120'],
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        Mechanic::create($validated);

        return redirect()->route('admin.mechanics.index')
            ->with('success', 'Data mekanik berhasil ditambahkan.');
    }

    public function edit(Mechanic $mechanic): View
    {
        return view('mechanics.edit', compact('mechanic'));
    }

    public function update(Request $request, Mechanic $mechanic): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'specialty' => ['nullable', 'string', 'max:120'],
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $mechanic->update($validated);

        return redirect()->route('admin.mechanics.index')
            ->with('success', 'Data mekanik berhasil diperbarui.');
    }

    public function destroy(Mechanic $mechanic): RedirectResponse
    {
        $mechanic->delete();

        return redirect()->route('admin.mechanics.index')
            ->with('success', 'Data mekanik berhasil dihapus.');
    }
}