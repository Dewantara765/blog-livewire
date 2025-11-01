<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;
use Livewire\Attributes\Title;


class Show extends Component
{
    public $post;
    public $pageTitle;

    public function mount($slug) {
        $this->post = Post::where('slug', $slug)->firstOrFail();
        
    }
    public function render()
    {

        return view('livewire.posts.show')
        ->title($this->post->title);
    }
}
