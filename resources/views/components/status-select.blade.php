@props(['post'])

<select wire:change="setStatus({{ $post->id }}, $event.target.value)" aria-label="Change status"
    class="rounded-md border border-neutral-200 bg-transparent px-2 py-1 text-xs dark:border-neutral-700 dark:bg-zinc-900">
    @foreach (\App\Models\Post::STATUSES as $value => $label)
        <option value="{{ $value }}" @selected($post->status === $value)>{{ $label }}</option>
    @endforeach
</select>
