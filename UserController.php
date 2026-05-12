<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use Illuminate\Http\Request;
class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', ['users' => $users]);
    }

    public function store(Request $request)
    {
        //バリデーションを実行
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);
        
        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        //ハッシュ化して保存
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/users');
    }
}