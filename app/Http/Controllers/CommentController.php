<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a newly created comment
     */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id'
        ]);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'book_id' => $request->book_id,
            'content' => $request->content,
            'parent_id' => $request->parent_id,
            'status' => 'approved' // Tự động duyệt
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bình luận đã được gửi thành công!',
            'comment' => $comment->load('user')
        ]);
    }

    /**
     * Get comments for a book
     */
    public function getBookComments($bookId)
    {
        $comments = Comment::with(['user', 'replies.user'])
            ->where('book_id', $bookId)
            ->where('status', 'approved')
            ->whereNull('parent_id') // Only top-level comments
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($comments);
    }

    /**
     * Delete a comment (only by the comment author)
     */
    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền xóa bình luận này!'
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa bình luận!'
        ]);
    }
}
