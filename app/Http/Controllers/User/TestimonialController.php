<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    /**
     * Simpan testimoni (hanya 1x)
     */
    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string'
        ]);

        // cek apakah user sudah pernah kirim
        $already = Testimonial::where('user_id', Auth::id())->first();

        if ($already) {
            return back()->with('error', 'Kamu sudah mengirim testimoni. Silakan edit.');
        }

        Testimonial::create([
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'message' => $request->message
        ]);

        return back()->with('success', 'Testimoni berhasil dikirim');
    }

    /**
     * Update testimoni (hanya milik sendiri)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string'
        ]);

        // ambil testimoni milik user
        $testi = Testimonial::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$testi) {
            return back()->with('error', 'Testimoni tidak ditemukan.');
        }

        $testi->update([
            'rating' => $request->rating,
            'message' => $request->message
        ]);

        return back()->with('success', 'Testimoni berhasil diupdate');
    }

    /**
     * Hapus testimoni (hanya milik sendiri)
     */
    public function destroy($id)
    {
        $testi = Testimonial::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$testi) {
            return back()->with('error', 'Testimoni tidak ditemukan.');
        }

        $testi->delete();

        return back()->with('success', 'Testimoni berhasil dihapus');
    }
}