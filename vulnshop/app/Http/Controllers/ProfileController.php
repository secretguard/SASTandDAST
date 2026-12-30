<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        $userId = session('user_id');
        if (!$userId) return redirect('/login');

        $user = User::find($userId);
        return view('profile.show', compact('user'));
    }

    public function uploadAvatar(Request $request)
    {
        $userId = session('user_id');
        if (!$userId) return redirect('/login');

        if ($request->hasFile('avatar')) {
            $file     = $request->file('avatar');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('uploads/avatars'), $filename);

            $user = User::find($userId);
            $user->avatar = '/uploads/avatars/' . $filename;
            $user->save();

            return back()->with('success', 'Avatar updated!');
        }

        return back()->with('error', 'No file uploaded');
    }
}
