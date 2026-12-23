<?php

use App\Livewire\Posts;
use App\Models\Post;
use App\Models\User;
use Livewire\Livewire;

test('only the boss can delete a task', function () {
    $boss = User::factory()->create(['role' => 'boss']);
    $staff = User::factory()->create();
    $task = Post::create(['title' => 'T', 'body' => 'x', 'user_id' => $staff->id]);

    Livewire::actingAs($staff)->test(Posts::class)->call('delete', $task->id)->assertForbidden();
    expect($task->fresh())->not->toBeNull();

    Livewire::actingAs($boss)->test(Posts::class)->call('delete', $task->id);
    expect($task->fresh())->toBeNull();
});
