<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Validation\Rule;
use Livewire\Component;

class StatusBoard extends Component
{
    public string $month = '';

    public string $year = '';

    public string $search = '';

    public function setStatus(int $id, string $status): void
    {
        validator(['status' => $status], ['status' => [Rule::in(array_keys(Post::STATUSES))]])->validate();

        $post = Post::visibleTo(auth()->user())->findOrFail($id);
        $post->update(['status' => $status, 'seen_at' => $post->seen_at ?? now()]);
    }

    public function markSeen(int $id): void
    {
        Post::visibleTo(auth()->user())->whereKey($id)->whereNull('seen_at')->update(['seen_at' => now()]);
    }

    public function render()
    {
        $posts = Post::visibleTo(auth()->user())->with('assignee')
            ->when($this->year !== '', fn ($q) => $q->whereYear('created_at', $this->year))
            ->when($this->month !== '', fn ($q) => $q->whereMonth('created_at', $this->month))
            ->orderByRaw("priority = 'urgent' desc") // urgent first
            ->latest()
            ->get()
            ->groupBy('status');

        // search only narrows the Doing list
        $posts['doing'] = $posts->get('doing', collect())
            ->filter(fn ($p) => $this->search === '' || stripos($p->title.' '.$p->body, $this->search) !== false);

        return view('livewire.status-board', [
            'posts' => $posts,
            'years' => Post::visibleTo(auth()->user())->pluck('created_at')->map->year->unique()->sortDesc(),
        ]);
    }
}
