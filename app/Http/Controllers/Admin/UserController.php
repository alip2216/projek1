<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Badge;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display list of users
     */
    public function index()
    {
        $users = User::select(
            'id',
            'name',
            'email',
            'role',
            'bmi',
            'height',
            'weight',
            'gender',
            'age',
            'created_at'
        )->latest()->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show form create user
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store new user
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:user,admin',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => $request->role,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    /**
     * Show user detail
     */
    public function show(User $user)
    {
        $latestBmi = $user->bmiHistories()
            ->orderBy('created_at', 'desc')
            ->first();

        $user->load('badges');
        $allBadges = Badge::orderBy('title')->get();

        return view('admin.users.show', compact('user', 'latestBmi', 'allBadges'));
    }
    /**
     * Show edit form
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:user,admin',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui');
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        // cegah hapus akun sendiri
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        // cek apakah user punya order
        $hasOrders = \App\Models\Order::where('user_id', $user->id)->exists();

        if ($hasOrders) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'User tidak bisa dihapus karena masih memiliki data order.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil dihapus');
    }

    public function giveBadge(Request $request, User $user)
    {
        $request->validate([
            'badge_id' => ['required', 'exists:badges,id'],
        ]);

        $badgeId = (int) $request->badge_id;

        $user->badges()->syncWithoutDetaching([
            $badgeId => ['earned_at' => now()],
        ]);

        return back()->with('success', 'Badge berhasil diberikan.');
    }

    public function removeBadge(Request $request, User $user)
    {
        $request->validate([
            'badge_id' => ['required', 'exists:badges,id'],
        ]);

        $user->badges()->detach((int) $request->badge_id);

        return back()->with('success', 'Badge berhasil dihapus dari user.');
    }
}
