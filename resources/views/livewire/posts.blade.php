<div>
    <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 text-zinc-500 dark:bg-zinc-900/50 dark:text-zinc-400">
                <tr>
                    <th class="px-8 py-4 font-medium">Post</th>
                    @if (auth()->user()->isBoss())
                        <th class="px-8 py-4 font-medium">Assigned to</th>
                    @endif
                    <th class="px-8 py-4 font-medium">Status</th>
                    <th class="px-8 py-4 font-medium">Priority</th>
                    <th class="px-8 py-4 font-medium">Created</th>
                    <th class="px-8 py-4"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse ($posts as $post)
                    <tr wire:key="post-{{ $post->id }}" class="hover:bg-zinc-50 dark:hover:bg-zinc-700/40">
                        <td class="max-w-md px-8 py-4">
                            <div class="truncate font-medium">{{ $post->title }}</div>
                            <div class="truncate text-zinc-500 dark:text-zinc-400">{{ $post->body }}</div>
                        </td>
                        @if (auth()->user()->isBoss())
                        <td class="whitespace-nowrap px-8 py-4">
                            @if ($post->assignee)
                                <div class="flex items-center gap-2">
                                    <flux:avatar size="xs" :name="$post->assignee->name" />
                                    {{ $post->assignee->name }}
                                </div>
                            @else
                                <span class="text-zinc-500">Unassigned</span>
                            @endif
                        </td>
                        @endif
                        <td class="whitespace-nowrap px-8 py-4">
                            <flux:badge size="sm" :color="['todo' => 'zinc', 'doing' => 'amber', 'done' => 'emerald'][$post->status] ?? 'zinc'">{{ \App\Models\Post::STATUSES[$post->status] ?? $post->status }}</flux:badge>
                        </td>
                        <td class="whitespace-nowrap px-8 py-4">
                            <flux:badge size="sm" :color="$post->priority === 'urgent' ? 'red' : 'zinc'">{{ $post->priority === 'urgent' ? 'Urgent' : 'Not urgent' }}</flux:badge>
                        </td>
                        <td class="whitespace-nowrap px-8 py-4 text-zinc-500">{{ $post->created_at?->format('M j, Y') }}</td>
                        <td class="px-8 py-4 text-right">
                            <flux:dropdown position="bottom" align="end">
                                <flux:button size="sm" variant="ghost" icon="ellipsis-horizontal" aria-label="Actions" />
                                <flux:menu>
                                    <flux:menu.item icon="eye" wire:click="show({{ $post->id }})">Show</flux:menu.item>
                                    <flux:menu.item icon="pencil-square" wire:click="edit({{ $post->id }})">Edit</flux:menu.item>
                                    @if (auth()->user()->isBoss())
                                        <flux:menu.separator />
                                        <flux:menu.item icon="trash" variant="danger" wire:click="delete({{ $post->id }})" wire:confirm="Are you sure you want to delete this post?">Delete</flux:menu.item>
                                    @endif
                                </flux:menu>
                            </flux:dropdown>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isBoss() ? 6 : 5 }}" class="px-4 py-10 text-center text-zinc-500">No posts yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <flux:modal name="edit-post" class="md:w-96">
        <form wire:submit="update" class="space-y-6">
            <div>
                <flux:heading size="lg">Edit post</flux:heading>
                <flux:text class="mt-2">Update this post's title and body.</flux:text>
            </div>

            <flux:input wire:model="editTitle" label="Title" />
            @error('editTitle') <flux:error>{{ $message }}</flux:error> @enderror

            <flux:textarea wire:model="editBody" label="Body" />
            @error('editBody') <flux:error>{{ $message }}</flux:error> @enderror

            <flux:select wire:model="editStatus" label="Status">
                @foreach (\App\Models\Post::STATUSES as $value => $label)
                    <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">Save changes</flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal name="show-post" class="md:w-96">
        <div class="space-y-6">
            <flux:heading size="lg">{{ $viewTitle }}</flux:heading>
            <flux:text class="whitespace-pre-wrap">{{ $viewBody }}</flux:text>
            <div class="flex justify-end">
                <flux:modal.close>
                    <flux:button>Close</flux:button>
                </flux:modal.close>
            </div>
        </div>
    </flux:modal>

    <livewire:post-create />
</div>
