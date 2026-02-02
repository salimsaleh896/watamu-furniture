<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    /**
     * Store a new question from a customer.
     */
    public function store(Request $request, $productId)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'comment' => 'required|string',
        ]);

        Comment::create([
            'furniture_id' => $productId,
            'customer_name' => $request->customer_name,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Your question has been submitted!');
    }

    /**
     * Update the comment with an admin reply.
     */
    public function reply(Request $request, Comment $comment)
    {
        $request->validate([
            'admin_reply' => 'required|string',
        ]);

        $comment->update([
            'admin_reply' => $request->admin_reply,
        ]);

        return back()->with('success', 'Reply posted successfully!');
    }

    /**
     * Delete a customer inquiry.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Inquiry deleted successfully!');
    }
}
