<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Like;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::where('user_id', auth()->id())
            ->with([
                'detail.buku' => function ($query) {
                    $query->with(['kategoris', 'etalase']);
                }
            ])
            ->latest()
            ->get();

        // 🔥 Ambil data pengembalian dengan payment_status
        $pengembalian = Pengembalian::whereHas('peminjaman', function($q) {
                            $q->where('user_id', auth()->id());
                        })
                        ->with(['peminjaman', 'detail.buku'])
                        ->latest()
                        ->get();

        $bukuDisukai = Like::where('user_id', auth()->id())
                            ->with(['buku.kategoris'])
                            ->latest()
                            ->get();

        return view('user.profile', compact('peminjaman', 'pengembalian', 'bukuDisukai'));
    }

    public function update(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $request->validate([
            'username' => 'required',
            'email' => 'required|email',
            'no_tlpn' => 'required',
            'password' => 'nullable|min:6',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = [
            'username' => $request->username,
            'email' => $request->email,
            'no_tlpn' => $request->no_tlpn,
        ];

        // PASSWORD
        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        // IMAGE
        if ($request->hasFile('image')) {

            if ($user->image && file_exists(public_path('uploads/users/'.$user->image))) {
                unlink(public_path('uploads/users/'.$user->image));
            }

            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/users'), $imageName);

            $data['image'] = $imageName;
        }

        $user->update($data);

        return back()->with('success', 'Profile berhasil diupdate');
    }
}