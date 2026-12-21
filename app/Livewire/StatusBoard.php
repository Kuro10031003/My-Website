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

        Post::findOrFail($id)->update(['status' => $status]);
    }

    public function render()
    {
        $posts = Post::query()
            ->when($this->year !== '', fn ($q) => $q->whereYear('created_at', $this->year))
            ->when($this->month !== '', fn ($q) => $q->whereMonth('created_at', $this->month))
            ->latest()
            ->get()
            ->groupBy('status');

        // search only narrows the Doing list
        $posts['doing'] = $posts->get('doing', collect())
            ->filter(fn ($p) => $this->search === '' || stripos($p->title.' '.$p->body, $this->search) !== false);

        return view('livewire.status-board', [
            'posts' => $posts,
            'years' => Post::pluck('created_at')->map->year->unique()->sortDesc(),
        ]);
    }
}
