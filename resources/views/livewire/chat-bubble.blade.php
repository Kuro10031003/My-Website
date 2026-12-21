<div wire:poll.3s x-data="{ open: false }" class="fixed bottom-6 right-6 z-50">
    <div x-show="open" x-cloak class="mb-3 flex h-[28rem] w-80 max-w-[calc(100vw-3rem)] flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-2xl dark:border-zinc-700 dark:bg-zinc-900">
        <div class="flex items-center justify-between bg-emerald-600 px-4 py-3 text-white">
            <span class="font-semibold">Chat</span>
            <button type="button" x-on:click="open = false" aria-label="Close chat"><flux:icon.x-mark class="size-5" /></button>
        </div>

        <div class="flex gap-1 overflow-x-auto border-b border-zinc-200 p-2 dark:border-zinc-700">
            <button type="button" wire:click="select(null)" wire:key="chat-group"
                class="shrink-0 rounded-full px-3 py-1 text-xs {{ $chatWith === null ? 'bg-emerald-600 text-white' : 'bg-zinc-100 dark:bg-zinc-800' }}">
                Everyone
            </button>
            @foreach ($people as $person)
                <button type="button" wire:click="select({{ $person->id }})" wire:key="chat-user-{{ $person->id }}"
                    class="shrink-0 rounded-full px-3 py-1 text-xs {{ $chatWith === $person->id ? 'bg-emerald-600 text-white' : 'bg-zinc-100 dark:bg-zinc-800' }}">
                    {{ $person->name }}
                </button>
            @endforeach
        </div>

        <div class="flex flex-1 flex-col-reverse gap-2 overflow-y-auto p-3">
            @forelse ($messages as $message)
                @php $mine = $message->sender_id === auth()->id(); @endphp
                <div wire:key="msg-{{ $message->id }}" class="flex flex-col {{ $mine ? 'items-end' : 'items-start' }}">
                    @if (! $mine && $chatWith === null)
                        <span class="text-xs text-zinc-500">{{ $message->sender?->name }}</span>
                    @endif
                    <div class="max-w-[85%] whitespace-pre-wrap break-words rounded-2xl px-3 py-2 text-sm {{ $mine ? 'bg-emerald-600 text-white' : 'bg-zinc-100 dark:bg-zinc-800' }}">{{ $message->body }}</div>
                    <span class="text-[10px] text-zinc-500">{{ $message->created_at?->format('H:i') }}</span>
                </div>
            @empty
                <div class="m-auto text-sm text-zinc-500">No messages yet. Say hi!</div>
            @endforelse
        </div>

        <form wire:submit="send" class="flex items-center gap-2 border-t border-zinc-200 p-2 dark:border-zinc-700">
            <input wire:model="body" type="text" maxlength="1000" placeholder="Type a message..." autocomplete="off"
                class="min-w-0 flex-1 rounded-full border border-zinc-200 bg-transparent px-3 py-2 text-sm dark:border-zinc-700" />
            <button type="submit" aria-label="Send" class="rounded-full bg-emerald-600 p-2 text-white"><flux:icon.paper-airplane class="size-4" /></button>
        </form>
    </div>

    <div class="flex justify-end">
        <button type="button" x-on:click="open = ! open" aria-label="Open chat"
            class="rounded-full bg-emerald-600 p-4 text-white shadow-lg hover:bg-emerald-700">
            <flux:icon.chat-bubble-left-right class="size-6" />
        </button>
    </div>
</div>
