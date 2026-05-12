<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Update;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateController extends Controller
{
    public function index()
    {
        $updates = Update::with('author')->orderBy('is_pinned', 'desc')->latest()->get();
        return view('admin.updates.index', compact('updates'));
    }

    public function create()
    {
        return view('admin.updates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'content'  => 'required|string',
            'category' => 'required|in:berita,tips,pengumuman,event',
            'excerpt'  => 'nullable|string|max:500',
            'status'   => 'required|in:draft,published',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads/updates', 'public');
        }

        Update::create([
            'author_id'    => Auth::id(),
            'title'        => $request->title,
            'slug'         => Str::slug($request->title) . '-' . Str::random(5),
            'excerpt'      => $request->excerpt,
            'content'      => $request->content,
            'image'        => $imagePath,
            'category'     => $request->category,
            'status'       => $request->status,
            'is_pinned'    => $request->boolean('is_pinned'),
            'published_at' => $request->status === 'published' ? now() : null,
        ]);

        return redirect()->route('admin.updates.index')->with('success', 'Artikel berhasil dipublikasikan.');
    }

    public function edit(Update $update)
    {
        return view('admin.updates.edit', compact('update'));
    }

    public function update(Request $request, Update $update)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'content'  => 'required|string',
            'category' => 'required|in:berita,tips,pengumuman,event',
            'status'   => 'required|in:draft,published',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'title'        => $request->title,
            'excerpt'      => $request->excerpt,
            'content'      => $request->content,
            'category'     => $request->category,
            'status'       => $request->status,
            'is_pinned'    => $request->boolean('is_pinned'),
            'published_at' => $request->status === 'published' && !$update->published_at ? now() : $update->published_at,
        ];

        // Handle upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($update->image && Storage::disk('public')->exists($update->image)) {
                Storage::disk('public')->delete($update->image);
            }
            $data['image'] = $request->file('image')->store('uploads/updates', 'public');
        }

        // Handle checkbox hapus gambar
        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            if ($update->image && Storage::disk('public')->exists($update->image)) {
                Storage::disk('public')->delete($update->image);
            }
            $data['image'] = null;
        }

        $update->update($data);

        return redirect()->route('admin.updates.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Update $update)
    {
        // Hapus file gambar dari storage jika ada
        if ($update->image && Storage::disk('public')->exists($update->image)) {
            Storage::disk('public')->delete($update->image);
        }

        $update->delete();
        return back()->with('success', 'Artikel berhasil dihapus.');
    }
}
