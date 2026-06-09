<?php

namespace App\Repositories;

use App\Models\ClassroomPost;
use App\Models\Module;
use Illuminate\Support\Collection;

class SearchRepository
{
    public function searchModules(string $term, int $limit = 8): Collection
    {
        return Module::query()
            ->select(['id', 'name'])
            ->where('name', 'like', "%{$term}%")
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    public function searchClassroomPosts(string $term, int $limit = 8): Collection
    {
        return ClassroomPost::query()
            ->with('module:id,name')
            ->select(['id', 'module_id', 'title', 'content'])
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhere('content', 'like', "%{$term}%");
            })
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }
}

