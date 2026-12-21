<div class="flex h-full w-full flex-1 flex-col gap-4">
    <div class="flex gap-2">
        <flux:select wire:model.live="month" class="max-w-44">
            <flux:select.option value="">All months</flux:select.option>
            @foreach (range(1, 12) as $m)
                <flux:select.option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="year" class="max-w-32">
            <flux:select.option value="">All years</flux:select.option>
            @foreach ($years as $y)
                <flux:select.option value="{{ $y }}">{{ $y }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    @php
        $card = 'flex min-h-0 flex-col overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700';
        $head = 'flex items-center justify-between border-b border-neutral-200 bg-zinc-50 px-4 py-3 dark:border-neutral-700 dark:bg-zinc-800';
        $list = 'flex-1 divide-y divide-neutral-200 overflow-y-auto dark:divide-neutral-700';
    @endphp

    {{-- Todo and Done: two equal cards --}}
    <div class="grid auto-rows-fr gap-4 md:grid-cols-2" style="height: 18rem">
        @foreach (['todo', 'done'] as $key)
            <div wire:key="col-{{ $key }}" class="{{ $card }}">
                <div class="{{ $head }}">
                    <flux:heading>{{ \App\Models\Post::STATUSES[$key] }}</flux:heading>
                    <flux:badge size="sm">{{ $posts->get($key, collect())->count() }}</flux:badge>
                </div>
                <ul class="{{ $list }}">
                    @forelse ($posts->get($key, collect()) as $post)
                        <li wire:key="item-{{ $post->id }}" class="px-4 py-3">
                            <div class="font-medium">{{ $post->title }}</div>
                            <div class="text-xs text-zinc-500">{{ $post->created_at?->format('M j, Y') }}</div>
                        </li>
                    @empty
                        <li class="px-4 py-6 text-center text-sm text-zinc-500">Nothing here.</li>
                    @endforelse
                </ul>
            </div>
        @endforeach
    </div>

    {{-- Doing: full width, searchable --}}
    <div wire:key="col-doing" class="{{ $card }} flex-1">
        <div class="{{ $head }}">
            <flux:heading>{{ \App\Models\Post::STATUSES['doing'] }}</flux:heading>
            <div class="flex items-center gap-2">
                <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Search doing..." size="sm" />
                <flux:badge size="sm">{{ $posts['doing']->count() }}</flux:badge>
            </div>
        </div>
        <ul class="{{ $list }}">
            @forelse ($posts['doing'] as $post)
                <li wire:key="item-{{ $post->id }}" class="px-4 py-3">
                    <div class="font-medium">{{ $post->title }}</div>
                    <div class="text-sm text-zinc-500">{{ $post->body }}</div>
                    <div class="text-xs text-zinc-500">{{ $post->created_at?->format('M j, Y') }}</div>
                </li>
            @empty
                <li class="px-4 py-6 text-center text-sm text-zinc-500">Nothing here.</li>
            @endforelse
        </ul>
    </div>
</div>
