<?php

namespace App\Services\Content;

use App\Models\BlogPost;
use Illuminate\Support\Collection;

class InsightsPageService
{
    /**
     * @return Collection<int, BlogPost>
     */
    public function index(): Collection
    {
        return BlogPost::query()
            ->published()
            ->ordered()
            ->with('author')
            ->get();
    }

    public function show(BlogPost $insight): BlogPost
    {
        return $insight->load('author');
    }
}
