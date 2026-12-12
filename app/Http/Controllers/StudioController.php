<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use Illuminate\Http\Request;

class StudioController extends Controller
{
    public function index()
    {
        $studios = Studio::latest()->get();
        return view('studios.index', compact('studios'));
    }

    public function create()
    {
        return view('studios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1',
            'price_per_hour' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:available,maintenance',
        ]);

        Studio::create($validated);

        return redirect()->route('studios.index')
            ->with('success', 'Ruangan studio berhasil ditambahkan!');
    }

    public function show(Studio $studio)
    {
        return view('studios.show', compact('studio'));
    }

    public function edit(Studio $studio)
    {
        return view('studios.edit', compact('studio'));
    }

    public function update(Request $request, Studio $studio)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1',
            'price_per_hour' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:available,maintenance',
        ]);

        $studio->update($validated);

        return redirect()->route('studios.index')
            ->with('success', 'Data ruangan studio berhasil diperbarui!');
    }

    public function destroy(Studio $studio)
    {
        $studio->delete();

        return redirect()->route('studios.index')
            ->with('success', 'Ruangan studio berhasil dihapus!');
    }
}