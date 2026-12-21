<div>
    <flux:modal name="create-post" class="md:w-96">
        <form wire:submit="save" class="space-y-6">
            <div>
                <flux:heading size="lg">Create post</flux:heading>
                <flux:text class="mt-2">Add a title and body for your post.</flux:text>
            </div>

            <flux:input wire:model="title" label="Title" placeholder="Post title" />
            @error('title') <flux:error>{{ $message }}</flux:error> @enderror

            <flux:textarea wire:model="body" label="Body" placeholder="Write your post..." />
            @error('body') <flux:error>{{ $message }}</flux:error> @enderror

            @if (auth()->user()->isBoss())
                <flux:select wire:model="assignee" label="Assign to" placeholder="Choose a person...">
                    @foreach ($employees as $employee)
                        <flux:select.option value="{{ $employee->id }}">{{ $employee->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                @error('assignee') <flux:error>{{ $message }}</flux:error> @enderror
            @endif

            <flux:select wire:model="priority" label="Priority">
                @foreach (\App\Models\Post::PRIORITIES as $value => $label)
                    <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model="status" label="Status">
                @foreach (\App\Models\Post::STATUSES as $value => $label)
                    <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">Save post</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
