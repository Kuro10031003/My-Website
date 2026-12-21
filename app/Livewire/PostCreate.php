<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Validation\Rule;
use Livewire\Component;

class PostCreate extends Component
{
    public string $title = '';
    public string $body = '';
    public string $status = 'todo';

    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'status' => ['required', Rule::in(array_keys(Post::STATUSES))],
        ]);

        Post::create($validated);
        $this->reset(['title', 'body', 'status']);
        $this->dispatch('post-created');
        $this->dispatch('modal-close', name: 'create-post');
    }

    public function render()
    {
        return view('livewire.post-create');
    }
}

