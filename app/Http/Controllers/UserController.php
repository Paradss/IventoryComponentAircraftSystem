<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginCheck(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            session([
                'role' => auth()->user()->role,
                'email' => auth()->user()->email
            ]);

            if (auth()->user()->role == 'officer') {
                return redirect('/component');
            }
            return redirect('/dashboard');
        }

        return redirect('/')->with('error', 'Email atau password salah');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }

    public function register()
    {
        return view('user.add');
    }

    public function registerCheck(Request $request)
    {
        if ($request->password !== $request->repeat_password) {
            return redirect()->back()->with('error', 'Password does not match.');
        }

        $validator = Validator::make($request->all(), [
            'name'            => 'required',
            'email'           => 'required',
            'password'        => 'required',
            'repeat_password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        }

        $defaultRole = 'teknisi';

        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['role'] = $defaultRole;
        $data['password'] = Hash::make($request->password);

        User::create($data);

        // User::create([
        //     'name'     => $request->name,
        //     'email'    => $request->email,
        //     'role'     => $defaultRole,
        //     'password' => Hash::make($request->password),
        // ]);

        return redirect()->route('account')->with('success', 'User has been added successfully.');
    }



    public function editUser(Request $request,$id) {
        $data = User::whereNull('deleted_at')->find($id);
        return view('user.edit', compact('data'));
    }

    public function updateUser(Request $request,$id) {

        $password = $request->password;

        if ($password == null) {
            $data = User::find($id);
            $data->name = $request->name;
            $data->email = $request->email;
            $data->save();
            return redirect('/account');
        }

        $data = User::find($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->password = Hash::make($request->password);
        $data->save();
        return redirect('/account');
    }

    public function deleteUser($id) {
        $data = User::where('id', $id)->update(['deleted_at' => now()]);
        return redirect('/account');
    }

    public function forgotPass() {
        return view('user.forgotpass');
    }

    public function restore($id)
    {
        User::where('id', $id)->update(['deleted_at' => null]);
        return redirect()->route('trash')->with('success', 'User Restored Successfully');
    }

    public function trash($id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('trash')->with('success', 'User Deleted Successfully');
    }
}
