<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::latest()->paginate(10);
        return view('admin.badge.index', compact('badges'));
    }

    public function create()
    {
        return view('admin.badge.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'icon' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $path = $request->file('icon')->store('badges', 'public');

        Badge::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'icon' => $path,
        ]);

        return redirect()->route('admin.badges.index')->with('success', 'Badge berhasil dibuat.');
    }

    public function show(Badge $badge)
    {
        return view('admin.badge.show', compact('badge'));
    }

    public function edit(Badge $badge)
    {
        return view('admin.badge.edit', compact('badge'));
    }

    public function update(Request $request, Badge $badge)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $path = $badge->icon;

        if ($request->hasFile('icon')) {
            if ($badge->icon) {
                Storage::disk('public')->delete($badge->icon);
            }
            $path = $request->file('icon')->store('badges', 'public');
        }

        $badge->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'icon' => $path,
        ]);

        return redirect()->route('admin.badges.index')->with('success', 'Badge berhasil diupdate.');
    }

    public function destroy(Badge $badge)
    {
        if ($badge->icon) {
            Storage::disk('public')->delete($badge->icon);
        }

        $badge->delete();

        return redirect()->route('admin.badges.index')->with('success', 'Badge berhasil dihapus.');
    }
}
