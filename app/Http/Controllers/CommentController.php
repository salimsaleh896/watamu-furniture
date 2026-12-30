<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Furniture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    private function ensureAdmin(): void
    {
        $user = Auth::user();

        if (!$user || ((int) $user->id !== 1 && empty($user->is_admin))) {
            abort(403, 'Unauthorized admin access.');
        }
    }

    /**
     * Store a new question from a customer.
     */
    public function store(Request $request, $productId)
    {
        Furniture::findOrFail($productId);

        $request->validate([
            'customer_name' => Auth::check() ? 'nullable|string|max:255' : 'required|string|max:255',
            'comment' => 'required|string|max:2000',
        ]);

        Comment::create([
            'furniture_id' => $productId,
            'customer_name' => Auth::check() ? Auth::user()->name : trim($request->customer_name),
            'comment' => trim($request->comment),
        ]);

        return back()->with('success', 'Your question has been submitted!');
    }

    /**
     * Update the comment with an admin reply.
     */
    public function reply(Request $request, Comment $comment)
    {
        $this->ensureAdmin();

        $request->validate([
            'admin_reply' => 'required|string|max:2000',
        ]);

        $comment->update([
            'admin_reply' => trim($request->admin_reply),
        ]);

        return back()->with('success', 'Reply posted successfully!');
    }

    /**
     * Delete a customer inquiry.
     */
    public function destroy(Comment $comment)
    {
        $this->ensureAdmin();

        $comment->delete();

        return back()->with('success', 'Inquiry deleted successfully!');
    }
}
