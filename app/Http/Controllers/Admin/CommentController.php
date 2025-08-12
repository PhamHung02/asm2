<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of comments
     */
    public function index()
    {
        $comments = Comment::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total' => Comment::count(),
            'pending' => Comment::pending()->count(),
            'approved' => Comment::approved()->count(),
            'rejected' => Comment::rejected()->count(),
        ];

        return view('admin.comments.index', compact('comments', 'stats'));
    }

    /**
     * Approve a comment
     */
    public function approve(Comment $comment)
    {
        $comment->approve();

        return response()->json([
            'success' => true,
            'message' => 'Đã duyệt bình luận!',
            'status' => $comment->status
        ]);
    }

    /**
     * Reject a comment
     */
    public function reject(Comment $comment)
    {
        $comment->reject();

        return response()->json([
            'success' => true,
            'message' => 'Đã từ chối bình luận!',
            'status' => $comment->status
        ]);
    }

    /**
     * Delete a comment
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return redirect()->route('admin.comments.index')
            ->with('success', 'Đã xóa bình luận!');
    }

    /**
     * Show comment details
     */
    public function show(Comment $comment)
    {
        $comment->load(['user', 'book', 'replies.user']);
        return view('admin.comments.show', compact('comment'));
    }

    /**
     * Get comment statistics
     */
    public function stats()
    {
        $stats = [
            'total' => Comment::count(),
            'pending' => Comment::pending()->count(),
            'approved' => Comment::approved()->count(),
            'rejected' => Comment::rejected()->count(),
        ];

        return response()->json($stats);
    }
}
