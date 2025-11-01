<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Rule;
use Livewire\WithFileUploads;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;


#[Title('Create Post')]
class Create extends Component
{
    use WithFileUploads;



    //title
    #[Rule('required', message: 'Masukkan Judul Post')]
    public $title;

    //content
    #[Rule('required', message: 'Masukkan Isi Post')]
    #[Rule('min:3', message: 'Isi Post Minimal 3 Karakter')]
    public $content;

    //slug
    #[Rule('required', message: 'Masukkan Isi Slug')]
    #[Rule('min:3', message: 'Isi Slug Minimal 3 Karakter')]
    #[Rule('unique:posts,slug', message: 'Slug sudah digunakan')]
    public $slug;

    /**
     * store
     *
     * @return void
     */
    public function store()
    {
        $this->validate();

        //store image in storage/app/public/posts


        //create post
        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'slug' => $this->slug,
        ]);

        
        //flash message
        session()->flash('message', 'Data Berhasil Disimpan.');

        //redirect
        return redirect()->route('posts.index');
    }
    public function render()
    {
        return view('livewire.posts.create');
    }
}
