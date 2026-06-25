<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Services\ReviewService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    protected $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function index()
    {
        $orders = $this->reviewService->getPurchasedOrdersForReview(auth()->id());
        $reviews = auth()->user()->reviews()->with('product')->latest()->get();
        return view('user.reviews', compact('orders', 'reviews'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        try {
            $this->reviewService->createReview(auth()->id(), $request->all());
            return back()->with('success', 'شكراً لتقييمك! سيتم نشر التقييم بعد المراجعة');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
