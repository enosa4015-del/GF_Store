<?php
namespace App\Repositories\Contracts;

interface ProductRepositoryInterface
{
    public function getAllActive();
    public function getBestSellers($limit = 8);
    public function getSpecialOffers($limit = 8);
    public function findByCategory($categoryId);
    public function findById($id);
    public function search($query);
    public function filter(array $filters);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getWithReviews($slug);
    public function getRelatedProducts($productId, $limit = 4);
}
