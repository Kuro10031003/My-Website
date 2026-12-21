<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;

class TaskBell extends Component
{
    public function markAllSeen(): void
    {
        Post::where('user_id', auth()->id())->whereNull('seen_at')->update(['seen_at' => now()]);
    }

    public function render()
    {
        return view('livewire.task-bell', [
            'new' => Post::where('user_id', auth()->id())->whereNull('seen_at')->latest()->get(),
        ]);
    }
}
