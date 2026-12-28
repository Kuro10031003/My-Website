<?php

use App\Livewire\Posts;
use App\Models\Post;
use App\Models\User;
use Livewire\Livewire;

test('filter shows only the picked status', function () {
    $staff = User::factory()->create();
    Post::create(['title' => 'Open task', 'body' => 'x', 'user_id' => $staff->id, 'status' => 'todo']);
    Post::create(['title' => 'Finished task', 'body' => 'x', 'user_id' => $staff->id, 'status' => 'done']);

    Livewire::actingAs($staff)->test(Posts::class)
        ->call('filter', 'done')->assertSee('Finished task')->assertDontSee('Open task')
        ->call('filter', '')->assertSee('Finished task')->assertSee('Open task');
});
