<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::orderBy('name')->paginate(15),
        ]);
    }

    public function block(Request $request, User $user): RedirectResponse
    {
        if ($error = $this->cannotManage($request, $user, 'blokkeren')) {
            return back()->with('error', $error);
        }

        $user->is_blocked = true;
        $user->save();

        return back()->with('status', "{$user->name} is geblokkeerd.");
    }

    public function unblock(Request $request, User $user): RedirectResponse
    {
        if ($error = $this->cannotManage($request, $user, 'deblokkeren')) {
            return back()->with('error', $error);
        }

        $user->is_blocked = false;
        $user->save();

        return back()->with('status', "{$user->name} is gedeblokkeerd.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($error = $this->cannotManage($request, $user, 'verwijderen')) {
            return back()->with('error', $error);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', "{$user->name} is verwijderd.");
    }

    /**
     * Admins may only manage normal users, never themselves or other admins.
     * Returns an error message, or null when the action is allowed.
     */
    private function cannotManage(Request $request, User $user, string $action): ?string
    {
        if ($request->user()->is($user)) {
            return "U kunt uw eigen account niet {$action}.";
        }

        if ($user->isAdmin()) {
            return "U kunt een beheerder niet {$action}.";
        }

        return null;
    }
}
