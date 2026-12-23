<?php

namespace App\Livewire;

use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ChatBubble extends Component
{
    public bool $open = false;

    public ?int $chatWith = null;

    public string $body = '';

    public string $searchPeople = '';

    public function select(int $userId): void
    {
        abort_unless($userId !== (int) Auth::id() && User::whereKey($userId)->exists(), 404);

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
            'chatWith' => ['required', 'integer', 'exists:users,id', 'not_in:'.Auth::id()],
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'recipient_id' => $validated['chatWith'],
            'body' => $validated['body'],
        ]);

        $this->reset('body');
    }

    public function render()
    {
        $me = Auth::id();
        $search = trim($this->searchPeople);

        $people = User::query()
            ->where('id', '!=', $me)
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->orderBy('name')
            ->get(['id', 'name']);

        $activePerson = $people->firstWhere('id', $this->chatWith)
            ?? User::query()->whereKey($this->chatWith)->first(['id', 'name']);

        // Read only when the window is really open on that person.
        if ($this->open && $this->chatWith !== null) {
            Message::where('sender_id', $this->chatWith)->where('recipient_id', $me)
                ->whereNull('seen_at')->update(['seen_at' => now()]);
        }

        // sender id => number of unread messages
        $unread = Message::where('recipient_id', $me)->whereNull('seen_at')
            ->selectRaw('sender_id, count(*) as total')->groupBy('sender_id')->pluck('total', 'sender_id');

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
            'unread' => $unread,
        ]);
    }
}
