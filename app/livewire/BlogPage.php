<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;
use App\Models\Category;

class BlogPage extends Component
{
    public $search = '';
    public $categoryFilter = '';
    public $vipOnly = false;
    
    public function toggleVipOnly()
    {
        $this->vipOnly = !$this->vipOnly;
    }
    
    public function render()
    {
        $categories = Category::withCount(['articles' => function ($query) {
            $query->where('is_published', true);
        }])->get();

        $query = Article::query()
            ->where('is_published', true)
            ->with(['author', 'category']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->categoryFilter) {
            $query->where('category_id', $this->categoryFilter);
        }

        if ($this->vipOnly) {
            // $query->where('is_vip', true); // Placeholder: is_vip column not yet available
        }

        $articles = $query->latest('published_at')->get();

        return view('livewire.blog-page', [
            'articles' => $articles,
            'categories' => $categories,
        ])->layout('layouts.app', ['title' => 'บทความและข่าวสาร - MobilePro LMS']);
    }
}
