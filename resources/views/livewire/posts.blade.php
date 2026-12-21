<div>
    <div class="mb-4 flex justify-end">
        <flux:modal.trigger name="create-post">
            <flux:button variant="primary">Create</flux:button>
        </flux:modal.trigger>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800">
                <tr>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Body</th>
                    <th class="px-4 py-3">Assigned to</th>
                    <th class="px-4 py-3">Priority</th>
                    <th class="px-4 py-3">Created</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr wire:key="post-{{ $post->id }}" class="border-t border-zinc-200 dark:border-zinc-700">
                        <td class="px-4 py-3 font-medium">{{ $post->title }}</td>
                        <td class="px-4 py-3">{{ $post->body }}</td>
                        <td class="px-4 py-3">{{ $post->assignee?->name ?? '-' }}</td>
                        <td class="px-4 py-3">@if ($post->priority === 'urgent')<flux:badge size="sm" color="red">Urgent</flux:badge>@else<span class="text-zinc-500">Not urgent</span>@endif</td>
                        <td class="px-4 py-3">{{ $post->created_at?->format('M j, Y') }}</td>
                        <td class="px-4 py-3 space-x-2">
                            <flux:button type="button" size="sm" wire:click="edit({{ $post->id }})">
                                Edit
                            </flux:button>
                                                        <flux:button type="button" size="sm" wire:click="show({{ $post->id }})">
                                Show
                            </flux:button>
<flux:button
                                type="button"
                                variant="danger"
                                size="sm"
                                wire:click="delete({{ $post->id }})"
                                wire:confirm="Are you sure you want to delete this post?"
                            >
                                Delete
                            </flux:button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-zinc-500">No posts yet.</td>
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



