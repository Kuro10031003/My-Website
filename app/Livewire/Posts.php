<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class Posts extends Component
{
    public $posts = [];

    public string $statusFilter = ''; // '' = all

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

    private function visible(): Builder
    {
        $user = Auth::user();
        if (! ($user instanceof User)) {
            abort(403);
        }

        return Post::visibleTo($user);
    }

    public function loadPosts(): void
    {
        $this->posts = $this->visible()
            ->when($this->statusFilter !== '', fn ($query) => $query->where('status', $this->statusFilter))
            ->with('assignee')
            ->latest()
            ->get();
    }

    public function filter(string $status): void
    {
        $this->statusFilter = $status;
        $this->loadPosts();
    }

    public function edit(int $postId): void
    {
        $post = $this->visible()->findOrFail($postId);

        $this->editingPostId = $post->id;
        $this->editTitle = $post->title;
        $this->editBody = $post->body;
        $this->editStatus = $post->status;

        $this->dispatch('modal-show', name: 'edit-post');
    }

    public function show(int $postId): void
    {
        $post = $this->visible()->findOrFail($postId);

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

        $this->visible()->findOrFail($this->editingPostId)->update([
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
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isBoss(), 403); // boss only

        $this->visible()->findOrFail($postId)->delete();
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
