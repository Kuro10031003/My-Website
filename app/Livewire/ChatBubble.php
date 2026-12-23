<?php

namespace App\Livewire;

use App\Models\Message;
use App\Models\User;
use Livewire\Component;

class ChatBubble extends Component
{
    public ?int $chatWith = null;

    public string $body = '';

    public string $searchPeople = '';

    public function select(int $userId): void
    {
        abort_unless($userId !== (int) auth()->id() && User::whereKey($userId)->exists(), 404);

        $this->chatWith = $userId;
        $this->reset('body');
    }

    public function backToChats(): void
    {
        $this->chatWith = null;
        $this->reset('body');
    }

    public function send(): void
    {
        $validated = $this->validate([
            'body' => ['required', 'string', 'max:1000'],
            'chatWith' => ['required', 'integer', 'exists:users,id', 'not_in:'.auth()->id()],
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'recipient_id' => $validated['chatWith'],
            'body' => $validated['body'],
        ]);

        $this->reset('body');
    }

    public function render()
    {
        $me = auth()->id();
        $search = trim($this->searchPeople);

        $people = User::query()
            ->where('id', '!=', $me)
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->orderBy('name')
            ->get(['id', 'name']);

        $activePerson = $people->firstWhere('id', $this->chatWith)
            ?? User::query()->whereKey($this->chatWith)->first(['id', 'name']);

        $messages = $this->chatWith === null
            ? collect()
            : Message::with('sender:id,name')
                ->where(fn ($query) => $query
                    ->where(fn ($sent) => $sent->where('sender_id', $me)->where('recipient_id', $this->chatWith))
                    ->orWhere(fn ($received) => $received->where('sender_id', $this->chatWith)->where('recipient_id', $me)))
                ->latest('id')
                ->limit(100)
                ->get();

        return view('livewire.chat-bubble', [
            'messages' => $messages,
            'people' => $people,
            'activePerson' => $activePerson,
        ]);
    }
}
