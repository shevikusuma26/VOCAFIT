<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GymClass;
use App\Models\User;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = GymClass::with('coach')->orderBy('schedule_date', 'desc')->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $coaches = User::role('coach')->where('status', 'active')->get();
        return view('admin.classes.create', compact('coaches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'coach_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:senam,boxing,yoga,pilates,zumba,crossfit,other',
            'schedule_date' => 'required|date|after_or_equal:today',
            'schedule_time' => 'required',
            'duration_minutes' => 'required|integer|min:15',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        GymClass::create($request->except(['_token', 'image']));

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil dibuat.');
    }

    public function edit(GymClass $class)
    {
        $coaches = User::role('coach')->where('status', 'active')->get();
        return view('admin.classes.edit', compact('class', 'coaches'));
    }

    public function update(Request $request, GymClass $class)
    {
        $request->validate([
            'coach_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:senam,boxing,yoga,pilates,zumba,crossfit,other',
            'schedule_date' => 'required|date',
            'schedule_time' => 'required',
            'duration_minutes' => 'required|integer|min:15',
            'capacity' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'status' => 'required|in:active,cancelled,completed',
        ]);

        $class->update($request->except(['_token', '_method']));
        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(GymClass $class)
    {
        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
