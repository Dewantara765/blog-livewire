<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Post;

#[Title('Home')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.posts.index',[
            'posts' => Post::latest()->paginate(5)
        ]);
    }
}
