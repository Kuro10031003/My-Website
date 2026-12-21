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
    public string $priority = 'normal';
    public ?int $assignee = null;

    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'status' => ['required', Rule::in(array_keys(Post::STATUSES))],
            'priority' => ['required', Rule::in(array_keys(Post::PRIORITIES))],
            'assignee' => [auth()->user()->isBoss() ? 'required' : 'nullable', 'exists:users,id'],
        ]);

        // Only a boss may pick the assignee; everyone else creates tasks for themselves.
        $userId = auth()->user()->isBoss() ? $validated['assignee'] : auth()->id();

        Post::create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'status' => $validated['status'],
            'priority' => $validated['priority'],
            'user_id' => $userId,
            'assigned_by' => auth()->id(),
            // a task you give yourself is not "new"; one sent to someone else is
            'seen_at' => $userId === auth()->id() ? now() : null,
        ]);
        $this->reset(['title', 'body', 'status', 'priority', 'assignee']);
        $this->dispatch('post-created');
        $this->dispatch('modal-close', name: 'create-post');
    }

    public function render()
    {
        return view('livewire.post-create', [
            'employees' => auth()->user()->isBoss() ? \App\Models\User::orderBy('name')->get(['id', 'name']) : collect(),
        ]);
    }
}

