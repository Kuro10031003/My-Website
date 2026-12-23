<x-layouts::app :title="__('Posts')">
    <div class="relative mb-6 w-full">
        <div class="mb-4 flex items-end justify-between gap-4">
            <div>
                <flux:heading size="xl" level="1">{{ __('Posts') }}</flux:heading>
                <flux:subheading size="lg">{{ __('Manage all the posts') }}</flux:subheading>
            </div>
            <flux:modal.trigger name="create-post">
                <flux:button variant="outline" icon="plus" class="rounded-full! px-5! border-emerald-600! text-emerald-600! dark:text-emerald-400!">{{ __('New post') }}</flux:button>
            </flux:modal.trigger>
        </div>
        <flux:separator variant="subtle" />
    </div>

    <livewire:posts />
</x-layouts::app>
