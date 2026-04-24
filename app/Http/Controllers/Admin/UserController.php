<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $users = User::where('role','user')
            ->when($search, function($query, $search){
                return $query->where(function($q) use ($search){
                    $q->where('username','like','%'.$search.'%')
                      ->orWhere('email','like','%'.$search.'%');
                });
            })
            ->get();

        return view('admin.user.index', compact('users','search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'email' => 'required|email',
            'no_tlpn' => 'required',
            'password' => 'required|min:6',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/users'), $imageName);
        }

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'no_tlpn' => $request->no_tlpn,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'image' => $imageName
        ]);

        return back()->with('success', 'User berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required',
            'email' => 'required|email',
            'no_tlpn' => 'required',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = [
            'username' => $request->username,
            'email' => $request->email,
            'no_tlpn' => $request->no_tlpn,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        // ✅ IMAGE UPDATE
        if ($request->hasFile('image')) {

            // hapus gambar lama kalau ada
            if ($user->image && file_exists(public_path('uploads/users/'.$user->image))) {
                unlink(public_path('uploads/users/'.$user->image));
            }

            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/users'), $imageName);

            $data['image'] = $imageName;
        }

        $user->update($data);

        return back()->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // optional: hapus gambar juga
        if ($user->image && file_exists(public_path('uploads/users/'.$user->image))) {
            unlink(public_path('uploads/users/'.$user->image));
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus');
    }

    public function export(Request $request)
    {
        return Excel::download(
            new UserExport($request->search),
            'data_user.xlsx'
        );
    }
}