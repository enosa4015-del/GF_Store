<?php
namespace App\Http\Controllers;

use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Http\Services\ReviewService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productRepo;
    protected $categoryRepo;
    protected $reviewService;

    public function __construct(
        ProductRepositoryInterface $productRepo,
        CategoryRepositoryInterface $categoryRepo,
        ReviewService $reviewService
    ) {
        $this->productRepo = $productRepo;
        $this->categoryRepo = $categoryRepo;
        $this->reviewService = $reviewService;
    }

    public function index(Request $request)
    {
        $categories = $this->categoryRepo->getAllActive();
        $filters = $request->only(['category_id', 'min_price', 'max_price', 'sort', 'search']);
        
        if ($request->filled('search')) {
            $products = $this->productRepo->search($request->search);
        } else {
            $products = $this->productRepo->filter($filters);
        }
        
        return view('products.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = $this->productRepo->getWithReviews($slug);
        $relatedProducts = $this->productRepo->getRelatedProducts($product->id);
        $avgRating = $product->avg_rating;
        $reviewsCount = $product->reviews_count;
        
        $canReview = false;
        if (auth()->check()) {
            $canReview = $this->reviewService->canReview(auth()->id(), $product->id);
        }
        
        return view('products.show', compact(
            'product', 'relatedProducts', 'avgRating', 'reviewsCount', 'canReview'
        ));
    }
}
