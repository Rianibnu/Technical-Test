<?php

namespace App\Http\Controllers;

use App\Models\Master;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MasterController extends Controller
{
    public function index()
    {
        $masters = Master::latest()->get();
        return Inertia::render('master/index', [
            'masters' => $masters
        ]);
    }

    public function create()
    {
        return Inertia::render('master/create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_code' => 'required|string|unique:masters,product_code|max:255',
            'product_name' => 'required|string|max:255',
            'product_description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Master::create($validated);

        return redirect()->route('masters.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Master $master)
    {
        return Inertia::render('master/edit', [
            'master' => $master
        ]);
    }

    public function update(Request $request, Master $master)
    {
        $validated = $request->validate([
            'product_code' => 'required|string|max:255|unique:masters,product_code,' . $master->id,
            'product_name' => 'required|string|max:255',
            'product_description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $master->update($validated);

        return redirect()->route('masters.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Master $master)
    {
        $master->delete();

        return redirect()->route('masters.index')->with('success', 'Produk berhasil dihapus.');
    }
}
