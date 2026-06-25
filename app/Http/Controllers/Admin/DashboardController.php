<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;

class DashboardController extends Controller
{
    protected $orderRepo;
    public function __construct(OrderRepositoryInterface $orderRepo)
    {
        $this->orderRepo = $orderRepo;
    }
    public function index()
    {
        $statistics = $this->orderRepo->getStatistics();
        $monthlyEarnings = $this->orderRepo->getMonthlyEarnings();
        $latestOrders = $this->orderRepo->getLatestOrders(10);
        $bestSellers = $this->orderRepo->getBestSellingProducts(10);
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        return view('admin.dashboard', compact('statistics', 'monthlyEarnings', 'latestOrders', 'bestSellers', 'totalUsers', 'totalProducts', 'totalCategories'));
    }
}