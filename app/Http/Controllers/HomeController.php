<?php
namespace App\Http\Controllers;

use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Models\Review;

class HomeController extends Controller
{
    protected $productRepo;
    protected $categoryRepo;

    public function __construct(ProductRepositoryInterface $productRepo, CategoryRepositoryInterface $categoryRepo)
    {
        $this->productRepo = $productRepo;
        $this->categoryRepo = $categoryRepo;
    }

    public function index()
    {
        $bestSellers = $this->productRepo->getBestSellers(8);
        $specialOffers = $this->productRepo->getSpecialOffers(4);
        $categories = $this->categoryRepo->getAllActive();
        $latestProducts = $this->productRepo->getAllActive()->take(8);
        $reviews = Review::where('is_approved', true)->with('user')->latest()->take(6)->get();
        
        return view('home.index', compact(
            'bestSellers', 'specialOffers', 'categories',
            'latestProducts', 'reviews'
        ));
    }
}
