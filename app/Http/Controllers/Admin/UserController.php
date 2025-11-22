<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'reparacteur');

        // Filter by approval status
        if ($request->has('approved')) {
            $query->where('is_approved', $request->approved === 'yes');
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Approve a user
     */
    public function approve(User $user)
    {
        $user->update([
            'is_approved' => true,
            'approved_at' => now(),
        ]);

        return redirect()->back()
            ->with('success', __('app.user_approved'));
    }

    /**
     * Reject/unapprove a user
     */
    public function reject(User $user)
    {
        $user->update([
            'is_approved' => false,
            'approved_at' => null,
        ]);

        return redirect()->back()
            ->with('success', 'User approval revoked.');
    }

    /**
     * Delete a user
     */
    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->back()
                ->with('error', 'Cannot delete admin users.');
        }

        $user->delete();

        return redirect()->back()
            ->with('success', 'User deleted successfully.');
    }
}
