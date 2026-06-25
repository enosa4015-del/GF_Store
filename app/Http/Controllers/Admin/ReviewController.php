<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\ReviewService;
use App\Models\Review;

class ReviewController extends Controller
{
    protected $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function index()
    {
        $pendingReviews = $this->reviewService->getPendingReviews();
        $approvedReviews = Review::where('is_approved', true)->with(['user', 'product'])->latest()->paginate(20);
        return view('admin.reviews.index', compact('pendingReviews', 'approvedReviews'));
    }

    public function approve($id)
    {
        $this->reviewService->approveReview($id);
        return back()->with('success', 'تم الموافقة على التقييم');
    }

    public function destroy($id)
    {
        Review::findOrFail($id)->delete();
        return back()->with('success', 'تم حذف التقييم');
    }
}
