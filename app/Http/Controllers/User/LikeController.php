<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Like;

class LikeController extends Controller
{
    public function toggle($buku_id)
    {
        $user_id = auth()->id();

        $like = Like::where('user_id', $user_id)
            ->where('buku_id', $buku_id)
            ->first();

        if ($like) {
            $like->delete();
            return response()->json([
                'liked' => false,
                'count' => Like::where('buku_id', $buku_id)->count()
            ]);
        }

        Like::create([
            'user_id' => $user_id,
            'buku_id' => $buku_id
        ]);

        return response()->json([
            'liked' => true,
            'count' => Like::where('buku_id', $buku_id)->count()
        ]);
    }
}
