<div class="flex h-full w-full flex-1 flex-col gap-4">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <flux:heading size="xl" level="1">{{ __('Dashboard') }}</flux:heading>
            <flux:subheading size="lg">{{ __('Track your tasks at a glance') }}</flux:subheading>
        </div>
        <div class="flex gap-2">
            <flux:select wire:model.live="month" class="w-44">
                <flux:select.option value="">All months</flux:select.option>
                @foreach (range(1, 12) as $m)
                    <flux:select.option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:select wire:model.live="year" class="w-32">
                <flux:select.option value="">All years</flux:select.option>
                @foreach ($years as $y)
                    <flux:select.option value="{{ $y }}">{{ $y }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </div>
    <flux:separator variant="subtle" />

    @php
        $card = 'flex min-h-0 flex-col overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700';
        $head = 'flex items-center justify-between border-b border-neutral-200 bg-zinc-50 px-4 py-3 dark:border-neutral-700 dark:bg-zinc-800';
        $dot = ['todo' => 'bg-zinc-400', 'doing' => 'bg-blue-500', 'done' => 'bg-green-500'];
        $row = fn ($post) => $post->isNewFor(auth()->user())
            ? 'border-s-4 border-s-amber-400 bg-amber-50 dark:bg-amber-400/10'
            : ($post->priority === 'urgent' ? 'border-s-4 border-s-red-500' : '');
        $list = 'max-h-72 flex-1 divide-y divide-neutral-200 overflow-y-auto dark:divide-neutral-700';
    @endphp

    {{-- Todo and Done: two equal cards --}}
    <div class="grid auto-rows-fr gap-4 md:grid-cols-2">
        @foreach (['todo', 'done'] as $key)
            <div wire:key="col-{{ $key }}" class="{{ $card }}">
                <div class="{{ $head }}">
                    <div class="flex items-center gap-2"><span class="size-2.5 rounded-full {{ $dot[$key] }}"></span><flux:heading>{{ \App\Models\Post::STATUSES[$key] }}</flux:heading></div>
                    <flux:badge size="sm">{{ $posts->get($key, collect())->count() }}</flux:badge>
                </div>
                <ul class="{{ $list }}">
                    @forelse ($posts->get($key, collect()) as $post)
                        <li wire:key="item-{{ $post->id }}" class="flex items-center justify-between gap-3 px-4 py-3 {{ $row($post) }}">
                            <div wire:click="markSeen({{ $post->id }})" class="cursor-pointer">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium">{{ $post->title }}</span>
                                    @if ($post->isNewFor(auth()->user()))<flux:badge size="sm" color="amber">New</flux:badge>@endif
                                    @if ($post->priority === 'urgent')<flux:badge size="sm" color="red">Urgent</flux:badge>@endif
                                </div>
                                <div class="text-xs text-zinc-500">{{ $post->created_at?->format('M j, Y') }}@if (auth()->user()->isBoss() && $post->assignee) &middot; {{ $post->assignee->name }}@endif</div>
                            </div>
                            <x-status-select :post="$post" />
                        </li>
                    @empty
                        <li class="px-4 py-6 text-center text-sm text-zinc-500">Nothing in {{ \App\Models\Post::STATUSES[$key] }}. Set a post's status on the Posts page.</li>
                    @endforelse
                </ul>
            </div>
        @endforeach
    </div>

    {{-- Doing: full width, searchable --}}
    <div wire:key="col-doing" class="{{ $card }} flex-1">
        <div class="{{ $head }}">
            <div class="flex items-center gap-2"><span class="size-2.5 rounded-full {{ $dot['doing'] }}"></span><flux:heading>{{ \App\Models\Post::STATUSES['doing'] }}</flux:heading></div>
            <div class="flex items-center gap-2">
                <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Search doing..." size="sm" />
                <flux:badge size="sm">{{ $posts['doing']->count() }}</flux:badge>
            </div>
        </div>
        <ul class="{{ $list }}">
            @forelse ($posts['doing'] as $post)
                <li wire:key="item-{{ $post->id }}" class="flex items-center justify-between gap-3 px-4 py-3 {{ $row($post) }}">
                    <div wire:click="markSeen({{ $post->id }})" class="cursor-pointer">
                        <div class="flex items-center gap-2">
                                    <span class="font-medium">{{ $post->title }}</span>
                                    @if ($post->isNewFor(auth()->user()))<flux:badge size="sm" color="amber">New</flux:badge>@endif
                                    @if ($post->priority === 'urgent')<flux:badge size="sm" color="red">Urgent</flux:badge>@endif
                                </div>
                        <div class="text-sm text-zinc-500">{{ $post->body }}</div>
                        <div class="text-xs text-zinc-500">{{ $post->created_at?->format('M j, Y') }}@if (auth()->user()->isBoss() && $post->assignee) &middot; {{ $post->assignee->name }}@endif</div>
                    </div>
                    <x-status-select :post="$post" />
                </li>
            @empty
                <li class="px-4 py-6 text-center text-sm text-zinc-500">{{ $search !== '' ? 'No Doing posts match your search.' : 'Nothing in Doing. Set a post\'s status on the Posts page.' }}</li>
            @endforelse
        </ul>
    </div>
</div>
