<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;

class PostCreate extends Component
{
    public string $title = '';
    public string $body = '';

    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        Post::create($validated);
        $this->reset(['title', 'body']);
        $this->dispatch('post-created');
        $this->dispatch('modal-close', name: 'create-post');
    }

    public function render()
    {
        return view('livewire.post-create');
    }
}

