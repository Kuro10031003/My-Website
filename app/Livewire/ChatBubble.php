<?php

namespace App\Livewire;

use App\Models\Message;
use App\Models\User;
use Livewire\Component;

class ChatBubble extends Component
{
    public ?int $chatWith = null; // null = group chat
    public string $body = '';

    public function select(?int $userId): void
    {
        $this->chatWith = $userId;
    }

    public function send(): void
    {
        $this->validate([
            'body' => ['required', 'string', 'max:1000'],
            'chatWith' => ['nullable', 'exists:users,id', 'not_in:'.auth()->id()],
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'recipient_id' => $this->chatWith,
            'body' => $this->body,
        ]);

        $this->reset('body');
    }

    public function render()
    {
        $me = auth()->id();

        $messages = Message::with('sender:id,name')->latest('id')->limit(50)
            ->when(
                $this->chatWith === null,
                fn ($q) => $q->whereNull('recipient_id'),
                fn ($q) => $q->where(fn ($w) => $w
                    ->where(fn ($x) => $x->where('sender_id', $me)->where('recipient_id', $this->chatWith))
                    ->orWhere(fn ($x) => $x->where('sender_id', $this->chatWith)->where('recipient_id', $me))),
            )
            ->get(); // newest first; the view stacks them bottom-up

        return view('livewire.chat-bubble', [
            'messages' => $messages,
            'people' => User::where('id', '!=', $me)->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
