<?php
namespace App\Repositories\Contracts;

interface CategoryRepositoryInterface
{
    public function getAll();
    public function getAllActive();
    public function findById($id);
    public function findBySlug($slug);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getWithProducts($slug);
}
