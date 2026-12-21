<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class Posts extends Component
{
    public $posts = [];
    public ?int $editingPostId = null;
    public string $editTitle = '';
    public string $editBody = '';
    public string $editStatus = 'todo';
    public ?int $viewingPostId = null;
    public string $viewTitle = '';
    public string $viewBody = '';

    public function mount(): void
    {
        $this->loadPosts();
    }

    public function loadPosts(): void
    {
        $this->posts = Post::latest()->get();
    }

    public function edit(int $postId): void
    {
        $post = Post::findOrFail($postId);

        $this->editingPostId = $post->id;
        $this->editTitle = $post->title;
        $this->editBody = $post->body;
        $this->editStatus = $post->status;

        $this->dispatch('modal-show', name: 'edit-post');
    }

    public function show(int $postId): void
    {
        $post = Post::findOrFail($postId);

        $this->viewingPostId = $post->id;
        $this->viewTitle = $post->title;
        $this->viewBody = $post->body;

        $this->dispatch('modal-show', name: 'show-post');
    }

    public function update(): void
    {
        $validated = $this->validate([
            'editTitle' => ['required', 'string', 'max:255'],
            'editBody' => ['required', 'string'],
            'editStatus' => ['required', Rule::in(array_keys(Post::STATUSES))],
        ]);

        Post::findOrFail($this->editingPostId)->update([
            'title' => $validated['editTitle'],
            'body' => $validated['editBody'],
            'status' => $validated['editStatus'],
        ]);

        $this->reset(['editingPostId', 'editTitle', 'editBody', 'editStatus']);
        $this->loadPosts();
        $this->dispatch('modal-close', name: 'edit-post');
    }

    public function delete(int $postId): void
    {
        Post::findOrFail($postId)->delete();
        $this->loadPosts();
    }

    #[On('post-created')]
    public function refreshPosts(): void
    {
        $this->loadPosts();
    }

    public function render()
    {
        return view('livewire.posts');
    }
}


