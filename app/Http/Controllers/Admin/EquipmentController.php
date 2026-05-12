<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EquipmentController extends Controller
{
    public function index()
    {
        $equipments = Equipment::orderBy('category')->orderBy('name')->get();
        $categories = $equipments->pluck('category')->unique();
        $stats = [
            'total' => $equipments->count(),
            'good' => $equipments->where('status', 'good')->count(),
            'damaged' => $equipments->where('status', 'damaged')->count(),
            'maintenance' => $equipments->where('status', 'maintenance')->count(),
        ];
        return view('admin.equipments.index', compact('equipments', 'categories', 'stats'));
    }

    public function create()
    {
        return view('admin.equipments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'status' => 'required|in:good,damaged,maintenance',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except(['_token', 'image']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('equipments', 'public');
        }

        Equipment::create($data);
        return redirect()->route('admin.equipments.index')->with('success', 'Alat berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment)
    {
        return view('admin.equipments.edit', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'status' => 'required|in:good,damaged,maintenance',
            'quantity' => 'required|integer|min:1',
        ]);

        $data = $request->except(['_token', '_method', 'image']);

        if ($request->hasFile('image')) {
            if ($equipment->image) Storage::disk('public')->delete($equipment->image);
            $data['image'] = $request->file('image')->store('equipments', 'public');
        }

        $equipment->update($data);
        return redirect()->route('admin.equipments.index')->with('success', 'Alat berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment)
    {
        if ($equipment->image) Storage::disk('public')->delete($equipment->image);
        $equipment->delete();
        return redirect()->route('admin.equipments.index')->with('success', 'Alat berhasil dihapus.');
    }
}
