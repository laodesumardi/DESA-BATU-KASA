<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;

class NewsDetail extends Component
{
    public $slug;
    public $article;

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->article = Article::where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Increment views
        $this->article->increment('views');
    }

    public function render()
    {
        $relatedArticles = Article::published()
            ->where('id', '!=', $this->article->id)
            ->where('type', $this->article->type)
            ->latest()
            ->take(4)
            ->get();

        return view('livewire.news-detail', [
            'article' => $this->article,
            'relatedArticles' => $relatedArticles,
        ]);
    }
}
