<div wire:poll.3s x-data="{ open: $wire.entangle('open').live }" class="fixed bottom-6 right-6 z-50">
    <div x-show="open" x-cloak class="fixed inset-0 z-50 bg-black/20 sm:flex sm:items-center sm:justify-center sm:p-6">
        <div class="flex h-[100dvh] w-full max-w-5xl overflow-hidden bg-white shadow-2xl dark:bg-zinc-900 sm:h-[min(42rem,calc(100dvh-3rem))] sm:flex-row sm:rounded-2xl sm:border sm:border-zinc-200 dark:sm:border-zinc-700">
            <aside class="{{ $chatWith === null ? 'flex' : 'hidden' }} w-full shrink-0 flex-col border-r border-zinc-200 dark:border-zinc-700 sm:w-80 sm:flex">
                <div class="flex items-center justify-between bg-emerald-600 px-4 py-4 text-white">
                    <div>
                        <h2 class="text-lg font-semibold">Chats</h2>
                        <p class="text-xs text-emerald-100">Choose someone to message</p>
                    </div>
                    <button type="button" x-on:click="open = false" aria-label="Close chat" class="rounded-full p-2 hover:bg-emerald-700">
                        <flux:icon.x-mark class="size-5" />
                    </button>
                </div>

                <div class="border-b border-zinc-200 p-3 dark:border-zinc-700">
                    <input wire:model.live.debounce.200ms="searchPeople" type="search" placeholder="Search conversations..." autocomplete="off"
                        class="w-full rounded-full border border-zinc-200 bg-zinc-50 px-4 py-2 text-sm outline-none focus:border-emerald-500 dark:border-zinc-700 dark:bg-zinc-800" />
                </div>

                <div class="flex-1 overflow-y-auto">
                    @forelse ($people as $person)
                        <button type="button" wire:key="chat-user-{{ $person->id }}" wire:click="select({{ $person->id }})"
                            class="flex w-full items-center gap-3 border-b border-zinc-100 px-4 py-3 text-left hover:bg-zinc-50 dark:border-zinc-800 dark:hover:bg-zinc-800 {{ $chatWith === $person->id ? 'bg-emerald-50 dark:bg-emerald-900/20' : '' }}">
                            <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-emerald-100 font-semibold text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200">
                                {{ mb_strtoupper(mb_substr($person->name, 0, 1)) }}
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-medium">{{ $person->name }}</span>
                                <span class="block truncate text-xs text-zinc-500">Open conversation</span>
                            </span>
                            @if ($unread->has($person->id))
                                <span class="rounded-full bg-red-600 px-2 py-0.5 text-xs font-semibold text-white">{{ $unread[$person->id] }}</span>
                            @endif
                        </button>
                    @empty
                        <div class="px-4 py-8 text-center text-sm text-zinc-500">No people found.</div>
                    @endforelse
                </div>
            </aside>

            <section class="{{ $chatWith !== null ? 'flex' : 'hidden' }} min-w-0 flex-1 flex-col sm:flex">
                @if ($activePerson)
                    <header class="flex items-center gap-3 border-b border-zinc-200 bg-white px-4 py-3 dark:border-zinc-700 dark:bg-zinc-900">
                        <button type="button" wire:click="backToChats" aria-label="Back to chats" class="rounded-full p-2 hover:bg-zinc-100 dark:hover:bg-zinc-800 sm:hidden">
                            <flux:icon.arrow-left class="size-5" />
                        </button>
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 font-semibold text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200">
                            {{ mb_strtoupper(mb_substr($activePerson->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <h2 class="truncate font-semibold">{{ $activePerson->name }}</h2>
                            <p class="text-xs text-zinc-500">Private conversation</p>
                        </div>
                        <button type="button" x-on:click="open = false" aria-label="Close chat" class="rounded-full p-2 hover:bg-zinc-100 dark:hover:bg-zinc-800">
                            <flux:icon.x-mark class="size-5" />
                        </button>
                    </header>

                    <div class="flex flex-1 flex-col-reverse gap-3 overflow-y-auto bg-zinc-50 p-4 dark:bg-zinc-950">
                        @forelse ($messages as $message)
                            @php $mine = (int) $message->sender_id === (int) auth()->id(); @endphp
                            <div wire:key="msg-{{ $message->id }}" class="flex flex-col {{ $mine ? 'items-end' : 'items-start' }}">
                                <div class="max-w-[85%] whitespace-pre-wrap break-words rounded-2xl px-4 py-2 text-sm shadow-sm {{ $mine ? 'rounded-br-md bg-emerald-600 text-white' : 'rounded-bl-md bg-white text-zinc-900 dark:bg-zinc-800 dark:text-zinc-100' }}">{{ $message->body }}</div>
                                <span class="mt-1 px-1 text-[10px] text-zinc-500">{{ $message->created_at?->format('H:i') }}</span>
                            </div>
                        @empty
                            <div class="m-auto max-w-xs text-center text-sm text-zinc-500">No messages yet. Send {{ $activePerson->name }} a message to start chatting.</div>
                        @endforelse
                    </div>

                    <form wire:submit="send" class="flex items-center gap-2 border-t border-zinc-200 bg-white p-3 dark:border-zinc-700 dark:bg-zinc-900">
                        <input wire:model="body" type="text" maxlength="1000" placeholder="Type a message..." autocomplete="off"
                            class="min-w-0 flex-1 rounded-full border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 dark:border-zinc-700 dark:bg-zinc-800" />
                        <button type="submit" aria-label="Send" class="rounded-full bg-emerald-600 p-3 text-white hover:bg-emerald-700">
                            <flux:icon.paper-airplane class="size-5" />
                        </button>
                    </form>
                @else
                    <div class="hidden flex-1 flex-col items-center justify-center gap-3 bg-zinc-50 text-center text-zinc-500 dark:bg-zinc-950 sm:flex">
                        <flux:icon.chat-bubble-left-right class="size-12 text-emerald-600" />
                        <p class="font-medium">Select a chat to start messaging</p>
                    </div>
                @endif
            </section>
        </div>
    </div>

    <button type="button" x-show="! open" x-on:click="open = true" aria-label="Open chat"
        class="relative rounded-full bg-emerald-600 p-4 text-white shadow-lg hover:bg-emerald-700">
        <flux:icon.chat-bubble-left-right class="size-6" />
        @if ($unread->isNotEmpty())
            <span class="absolute -right-1 -top-1 flex items-center gap-1 rounded-full bg-red-600 px-1.5 py-0.5 text-xs font-semibold">
                <flux:icon.bell class="size-3" />
                {{ $unread->sum() }}
                <span class="sr-only">unread messages</span>
            </span>
        @endif
    </button>
</div>
