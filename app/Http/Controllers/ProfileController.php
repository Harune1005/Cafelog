<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    private $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    // プロフィール表示
    public function show($id)
    {
        $user = $this->user->findOrFail($id);
        return view('users.profile.show')->with('user', $user);
    }

    // 編集ページ表示
    public function edit()
    {
        $user = $this->user->findOrFail(Auth::id());
        return view('users.profile.edit')->with('user', $user);
    }

    // 更新処理（プロフィール + パスワードまとめて）
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:50'],
            'email'         => ['required', 'email', 'unique:users,email,' . $user->id],
            'introduction'  => ['nullable', 'string', 'max:200'],
            'avatar'        => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:2048'],

            // パスワード関連（入力されている場合のみチェック）
            'current_password' => ['nullable', 'required_with:password'],
            'password'         => ['nullable', 'confirmed', 'min:8'],
        ]);

        // 基本情報更新
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->introduction = $validated['introduction'] ?? $user->introduction;

        // アバターアップロード
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = '/storage/' . $path;
        }

        // パスワード更新
        if (!empty($validated['password'])) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'The current password is incorrect.']);
            }
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('profile.show', $user->id)
            ->with('success', 'Profile updated successfully!');
    }

    // フォロワー一覧
    public function followers($id)
    {
        $user = $this->user->findOrFail($id);
        return view('users.profile.followers')->with('user', $user);
    }

    // フォロー一覧
    public function following($id)
    {
        $user = $this->user->findOrFail($id);
        return view('users.profile.following')->with('user', $user);
    }
}
