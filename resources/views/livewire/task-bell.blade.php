<div wire:poll.5s x-data="{ open: false }" class="relative px-2">
    <button type="button" x-on:click="open = ! open" aria-label="Notifications"
        class="relative flex w-full items-center gap-2 rounded-lg px-2 py-2 text-sm text-zinc-600 hover:bg-zinc-200 dark:text-zinc-300 dark:hover:bg-zinc-800">
        <flux:icon.bell class="size-5" />
        <span>{{ __('Notifications') }}</span>
        @if ($new->count())
            <span class="ms-auto rounded-full bg-red-500 px-2 text-xs font-semibold text-white">{{ $new->count() }}</span>
        @endif
    </button>

    <div x-show="open" x-cloak x-on:click.outside="open = false"
        class="absolute bottom-full start-2 z-50 mb-2 w-72 rounded-xl border border-zinc-200 bg-white p-2 shadow-lg dark:border-zinc-700 dark:bg-zinc-800">
        @forelse ($new as $task)
            <a href="{{ route('dashboard') }}" wire:navigate wire:key="bell-{{ $task->id }}"
                class="block rounded-lg px-3 py-2 text-sm hover:bg-zinc-100 dark:hover:bg-zinc-700">
                <div class="font-medium">{{ $task->title }}</div>
                <div class="text-xs text-zinc-500">
                    New task{{ $task->priority === 'urgent' ? ' - URGENT' : '' }} &middot; {{ $task->created_at?->diffForHumans() }}
                </div>
            </a>
        @empty
            <div class="px-3 py-4 text-center text-sm text-zinc-500">No new tasks.</div>
        @endforelse

        @if ($new->count())
            <button type="button" wire:click="markAllSeen" class="mt-1 w-full rounded-lg px-3 py-2 text-start text-xs text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-700">
                Mark all as read
            </button>
        @endif
    </div>
</div>
