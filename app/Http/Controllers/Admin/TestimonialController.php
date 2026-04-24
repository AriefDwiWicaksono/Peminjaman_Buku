<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::with('user')->latest();

        // 🔍 FITUR SEARCH
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('message', 'like', "%{$search}%")
                  ->orWhereHas('user', function($user) use ($search) {
                      $user->where('username', 'like', "%{$search}%");
                  });
            });
        }

        $testimonials = $query->get();

        return view('admin.testimoni.index', compact('testimonials'));
    }

    public function show($id)
    {
        $testimonial = Testimonial::with('user')->findOrFail($id);
        return response()->json([
            'id' => $testimonial->id,
            'rating' => $testimonial->rating,
            'message' => $testimonial->message,
            'created_at' => $testimonial->created_at->format('d-m-Y H:i'),
            'user' => [
                'id' => $testimonial->user->id,
                'username' => $testimonial->user->username,
                'email' => $testimonial->user->email,
                'image' => $testimonial->user->image
            ]
        ]);
    }

    public function destroy($id)
    {
        try {
            $testimonial = Testimonial::findOrFail($id);
            $testimonial->delete();

            return response()->json([
                'success' => true,
                'message' => 'Testimoni berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}