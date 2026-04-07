<?php

namespace App\Interfaces;

interface EventRepositoryInterface
{
    public function getAllPublished();
    public function findBySlug($slug);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getPendingApproval();
}
