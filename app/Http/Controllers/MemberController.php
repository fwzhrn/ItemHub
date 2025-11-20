<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function create()
    {
        return view('admin.member-create');
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'nohp' => 'required|max:13',
            'address' => 'required|string',
            'password' => 'required',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'level' => 'member',
        ]);

        // if ($request->hasFile('image')) {
        //     $image = $request->file('image');
        //     $fileName = time() . "-" . $user->id . "." . $image->getClientOriginalExtension();
        //     $image->storeAs('member', $fileName);
        // } else {
        //     $fileName = "-";
        // }

        Member::create([
            'name' => $request->name,
            'nohp' => $request->nohp,
            'address' => $request->address,
            'users_id' => $user->id,
            // 'image' => $fileName
        ]);

        return redirect()->route('admin.member')->with('success', 'Saved member successfully');
    }

    public function registerForm()
    {
        return view('register'); 
    }

    public function registerSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nohp' => 'required|string|max:13',
            'address' => 'required|string|max:255',
            'password' => 'required|string|min:3|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => 'member',
        ]);

        Member::create([
            'name' => $request->name,
            'nohp' => $request->nohp,
            'address' => $request->address,
            'users_id' => $user->id,
        ]);

        return redirect()->route('member.login')->with('success', 'Registrasi berhasil! Silakan login.');
    }


    public function edit($id)
    {
        try {
            $decryptId = Crypt::decrypt($id);
            $member = Member::with('user')->findOrFail($decryptId);
            return view('admin.member-edit', compact('member'));
        } catch (DecryptException $e) {
            return redirect()->route('admin.member')->with('error', 'Invalid member ID');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $decryptId = Crypt::decrypt($id);
            $member = Member::findOrFail($decryptId);

            $request->validate([
                'name' => 'required|string',
                'email' => 'required|email',
                'nohp' => 'required|max:13',
                'address' => 'required|string',
                // 'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            $user = $member->user;
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // if ($request->hasFile('image')) {
            //     if ($member->image && $member->image !== '-') {
            //         Storage::delete('member/' . $member->image);
            //     }

            //     $image = $request->file('image');
            //     $fileName = time() . "-" . $user->id . "." . $image->getClientOriginalExtension();
            //     $image->storeAs('member', $fileName);
            // } else {
            //     $fileName = $member->image;
            // }

            $member->update([
                'name' => $request->name,
                'nohp' => $request->nohp,
                'address' => $request->address,
                // 'image' => $fileName,
            ]);

            return redirect()->route('admin.member')->with('success', 'Member updated successfully');
        } catch (DecryptException $e) {
            return redirect()->route('admin.member')->with('error', 'Invalid member ID');
        }
    }

    public function delete($id)
    {
        try {
            $decryptId = Crypt::decrypt($id);
            $member = Member::findOrFail($decryptId);

            if ($member->image && $member->image !== '-') {
                Storage::delete('member/' . $member->image);
            }

            $member->user->delete();
            $member->delete();

            return redirect()->route('admin.member')->with('success', 'Member deleted successfully');
        } catch (DecryptException $e) {
            return redirect()->route('admin.member')->with('error', 'Invalid member ID');
        }
    }
    
}
