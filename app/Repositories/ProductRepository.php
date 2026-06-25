<?php
namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class ProductRepository implements ProductRepositoryInterface
{
    public function getAllActive()
    {
        return Product::where('is_active', true)
            ->with('category')
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getBestSellers($limit = 8)
    {
        return Product::where('is_active', true)
            ->where('is_best_seller', true)
            ->with('category')
            ->take($limit)
            ->get();
    }

    public function getSpecialOffers($limit = 8)
    {
        return Product::where('is_active', true)
            ->where('has_special_offer', true)
            ->whereNotNull('sale_price')
            ->with('category')
            ->take($limit)
            ->get();
    }

    public function findByCategory($categoryId)
    {
        return Product::where('is_active', true)
            ->where('category_id', $categoryId)
            ->with('category')
            ->paginate(12);
    }

    public function findById($id)
    {
        return Product::with(['category', 'images', 'reviews.user'])->findOrFail($id);
    }

    public function search($query)
    {
        return Product::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->with('category')
            ->paginate(12);
    }

    public function filter(array $filters)
    {
        $query = Product::where('is_active', true)->with('category');
        
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        
        if (!empty($filters['min_price'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('price', '>=', $filters['min_price'])
                  ->orWhere(function ($q2) use ($filters) {
                      $q2->whereNotNull('sale_price')
                         ->where('sale_price', '>=', $filters['min_price']);
                  });
            });
        }
        
        if (!empty($filters['max_price'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('price', '<=', $filters['max_price'])
                  ->orWhere(function ($q2) use ($filters) {
                      $q2->whereNotNull('sale_price')
                         ->where('sale_price', '<=', $filters['max_price']);
                  });
            });
        }
        
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'name':
                    $query->orderBy('name', 'asc');
                    break;
                default:
                    $query->orderBy('sort_order')->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('sort_order')->orderBy('created_at', 'desc');
        }
        
        return $query->paginate(12)->withQueryString();
    }

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update($id, array $data)
    {
        $product = Product::findOrFail($id);
        $product->update($data);
        return $product;
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
        return $product->delete();
    }

    public function getWithReviews($slug)
    {
        return Product::with(['category', 'images', 'reviews' => function ($q) {
            $q->where('is_approved', true)->with('user');
        }])->where('slug', $slug)->firstOrFail();
    }

    public function getRelatedProducts($productId, $limit = 4)
    {
        $product = Product::findOrFail($productId);
        if (!$product) return collect();
        return Product::where('is_active', true)
            ->where('id', '!=', $productId)
            ->where('category_id', $product->category_id)
            ->take($limit)
            ->get();
    }
}
