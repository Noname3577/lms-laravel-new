<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Article;

class BlogDetailPage extends Component
{
    public $slug;
    public $article;
    public $relatedArticles = [];

    public function mount($slug)
    {
        $this->slug = $slug;
        
        $articleModel = Article::where('slug', $slug)
            ->with(['author', 'category'])
            ->first();

        if (!$articleModel) {
            $this->article = null;
            return;
        }

        // Calculate read time (approx 200 words/min)
        $wordCount = str_word_count(strip_tags($articleModel->content));
        $readTime = ceil($wordCount / 200);
        if ($readTime < 1) $readTime = 1;

        // Map to view structure
        $this->article = [
            'id' => $articleModel->id,
            'title' => $articleModel->title,
            'slug' => $articleModel->slug,
            'excerpt' => $articleModel->excerpt,
            'content' => $articleModel->content,
            'image' => $articleModel->image,
            'author' => $articleModel->author_name,
            'author_avatar' => $articleModel->author && $articleModel->author->avatar_url ? $articleModel->author->avatar_url : 'https://ui-avatars.com/api/?name='.urlencode($articleModel->author_name),
            'date' => $articleModel->date,
            'read_time' => $readTime . ' นาที',
            'views' => $articleModel->views,
            'category' => $articleModel->category_name,
            'is_vip' => $articleModel->is_vip,
            'tags' => [], // Tags not yet implemented in model
        ];
        
        // Related articles
        $query = Article::where('id', '!=', $articleModel->id);
        
        if ($articleModel->category_id) {
            $query->where('category_id', $articleModel->category_id);
        }
        
        $this->relatedArticles = $query->inRandomOrder()
            ->take(2)
            ->get()
            ->map(function($a) {
                return [
                    'title' => $a->title,
                    'slug' => $a->slug,
                    'excerpt' => $a->excerpt,
                    'image' => $a->image,
                    'date' => $a->date,
                    'category' => $a->category_name,
                    'is_vip' => $a->is_vip,
                ];
            })->toArray();
    }

    public function render()
    {
        return view('livewire.blog-detail-page')
            ->layout('layouts.app', ['title' => ($this->article['title'] ?? 'Article') . ' - MobilePro LMS']);
    }
}
