<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $buku_id)
    {
        $comment = Comment::create([
            'user_id'  => auth()->id(),
            'buku_id'  => $buku_id,
            'komentar' => $request->komentar
        ]);

        // load user beserta field foto-nya
        return response()->json($comment->load('user'));
    }

    // 💬 REPLY
    public function reply(Request $request, $id)
    {
        $parent = Comment::findOrFail($id);

        $reply = Comment::create([
            'user_id'   => auth()->id(),
            'buku_id'   => $parent->buku_id,
            'komentar'  => $request->komentar,
            'parent_id' => $id
        ]);

        return response()->json($reply->load('user'));
    }

    // 🗑 DELETE OWN COMMENT
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        if ($comment->user_id != auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $comment->delete();

        return response()->json(['success' => true]);
    }
}