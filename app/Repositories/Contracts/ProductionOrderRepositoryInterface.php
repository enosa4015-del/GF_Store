<?php
namespace App\Repositories\Contracts;

interface ProductionOrderRepositoryInterface
{
    public function getAll();
    public function findById($id);
    public function findByOrder($orderId);
    public function findByStatus($status);
    public function create(array $data);
    public function updateStatus($id, $status, $notes = null, $changedBy = null);
    public function getInProduction();
    public function getReady();
    public function getLate();
    public function getStatistics();
    public function getDashboardData();
    public function getMostProducedProducts($limit = 10);
    public function getDailyStats($date = null);
    public function getMonthlyStats($year = null, $month = null);
    public function getAveragePrepTime();
}
