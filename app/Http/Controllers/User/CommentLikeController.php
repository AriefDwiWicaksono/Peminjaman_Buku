<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CommentLike;

class CommentLikeController extends Controller
{
    public function toggle($id)
    {
        $like = CommentLike::where('user_id', auth()->id())
            ->where('comment_id', $id)
            ->first();

        if ($like) {
            $like->delete();
        } else {
            CommentLike::create([
                'user_id' => auth()->id(),
                'comment_id' => $id
            ]);
        }

        return response()->json([
            'count' => CommentLike::where('comment_id', $id)->count()
        ]);
    }
}