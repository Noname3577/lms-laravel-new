<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ArticlesPage extends Component
{
    public $search = '';
    public $articleId;
    public $title = '';
    public $slug = '';
    public $excerpt = '';
    public $content = '';
    public $categoryId = '';
    public $is_published = false;
    public $comments_enabled = false;
    public $showModal = false;

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function editArticle($articleId)
    {
        $article = DB::table('articles')->where('id', $articleId)->first();

        if (!$article) {
            return;
        }

        $this->articleId = $article->id;
        $this->title = $article->title;
        $this->slug = $article->slug;
        $this->excerpt = $article->excerpt ?? '';
        $this->content = $article->content ?? '';
        $this->categoryId = $article->category_id ?? '';
        $this->is_published = (bool) $article->is_published;
        $this->comments_enabled = (bool) $article->comments_enabled;

        $this->showModal = true;
    }

    public function resetForm()
    {
        $this->articleId = null;
        $this->title = '';
        $this->slug = '';
        $this->excerpt = '';
        $this->content = '';
        $this->categoryId = '';
        $this->is_published = false;
        $this->comments_enabled = false;
    }

    public function saveArticle()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'categoryId' => 'nullable|string|max:255',
            'is_published' => 'boolean',
            'comments_enabled' => 'boolean',
        ]);

        $slug = $this->slug ?: Str::slug($this->title);
        $slugExists = DB::table('articles')
            ->where('slug', $slug)
            ->when($this->articleId, function ($query) {
                $query->where('id', '!=', $this->articleId);
            })
            ->exists();

        if ($slugExists) {
            $this->addError('slug', 'Slug ถูกใช้งานแล้ว');
            return;
        }

        $authorId = session('user_id') ?: DB::table('profiles')->where('role', 'admin')->value('id');

        if (!$authorId) {
            $this->addError('title', 'ไม่พบผู้ใช้งานที่มีสิทธิ์เขียนบทความ');
            return;
        }

        $payload = [
            'title' => $this->title,
            'slug' => $slug,
            'excerpt' => $this->excerpt ?: null,
            'content' => $this->content,
            'category_id' => $this->categoryId ?: null,
            'is_published' => $this->is_published,
            'comments_enabled' => $this->comments_enabled,
            'published_at' => $this->is_published ? now() : null,
            'updated_at' => now(),
        ];

        if ($this->articleId) {
            DB::table('articles')->where('id', $this->articleId)->update($payload);
            session()->flash('message', 'อัปเดตบทความสำเร็จ');
        } else {
            DB::table('articles')->insert(array_merge($payload, [
                'id' => Str::uuid()->toString(),
                'author_id' => $authorId,
                'created_at' => now(),
            ]));
            session()->flash('message', 'เพิ่มบทความสำเร็จ');
        }

        $this->closeModal();
    }

    public function togglePublish($articleId)
    {
        $article = DB::table('articles')->where('id', $articleId)->first();

        if (!$article) {
            return;
        }

        $isPublished = !$article->is_published;

        DB::table('articles')
            ->where('id', $articleId)
            ->update([
                'is_published' => $isPublished,
                'published_at' => $isPublished ? now() : null,
                'updated_at' => now(),
            ]);

        session()->flash('message', $isPublished ? 'เผยแพร่บทความแล้ว' : 'ยกเลิกการเผยแพร่แล้ว');
    }

    public function deleteArticle($articleId)
    {
        DB::table('articles')->where('id', $articleId)->delete();
        session()->flash('message', 'ลบบทความสำเร็จ');
    }

    public function render()
    {
        $articles = DB::table('articles')
            ->leftJoin('categories', 'articles.category_id', '=', 'categories.id')
            ->leftJoin('profiles', 'articles.author_id', '=', 'profiles.id')
            ->select(
                'articles.*',
                'categories.name as category_name',
                'profiles.username as author_username'
            )
            ->when($this->search, function ($query) {
                $query->where(function ($inner) {
                    $inner->where('articles.title', 'like', '%' . $this->search . '%')
                        ->orWhere('articles.slug', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('articles.created_at', 'desc')
            ->get();

        $categories = DB::table('categories')->orderBy('name')->get();

        return view('livewire.admin.articles-page', [
            'articles' => $articles,
            'categories' => $categories,
        ])->layout('layouts.admin', ['title' => 'จัดการบทความ - Admin']);
    }
}
