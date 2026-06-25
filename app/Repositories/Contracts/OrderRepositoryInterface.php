<?php
namespace App\Repositories\Contracts;

interface OrderRepositoryInterface
{
    public function getAll();
    public function findById($id);
    public function findByUser($userId);
    public function create(array $data);
    public function updateStatus($id, $status);
    public function getStatistics();
    public function getMonthlyEarnings($year = null);
    public function getLatestOrders($limit = 10);
    public function getBestSellingProducts($limit = 10);
}
