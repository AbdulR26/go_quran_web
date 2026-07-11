<?php

namespace App\Repositories\Contracts;

use App\Models\Guide;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface GuideRepositoryInterface
{
    public function all(): Collection;
    
    public function paginate(int $perPage = 10, array $filters = []): LengthAwarePaginator;
    
    public function find(int $id): ?Guide;
    
    public function findBySlug(string $slug): ?Guide;
    
    public function create(array $data): Guide;
    
    public function update(Guide $guide, array $data): Guide;
    
    public function delete(Guide $guide): bool;
    
    public function toggleFeatured(Guide $guide): bool;
}
