<?php

use App\Livewire\StatusBoard;
use App\Models\Post;
use App\Models\User;
use Livewire\Livewire;

test('board groups posts by status and filters by month and year', function () {
    $this->actingAs(User::factory()->create());

    Post::create(['title' => 'Old task', 'body' => 'x', 'status' => 'done'])
        ->forceFill(['created_at' => '2025-03-10'])->save();
    Post::create(['title' => 'New task', 'body' => 'x', 'status' => 'doing']);

    Livewire::test(StatusBoard::class)
        ->assertSee('Old task')->assertSee('New task')
        ->set('year', '2025')->set('month', '3')
        ->assertSee('Old task')->assertDontSee('New task');
});

test('search only narrows the doing list', function () {
    $this->actingAs(User::factory()->create());

    Post::create(['title' => 'Alpha', 'body' => 'x', 'status' => 'doing']);
    Post::create(['title' => 'Beta', 'body' => 'x', 'status' => 'doing']);
    Post::create(['title' => 'Gamma', 'body' => 'x', 'status' => 'todo']);

    Livewire::test(StatusBoard::class)
        ->set('search', 'alp')
        ->assertSee('Alpha')->assertDontSee('Beta')->assertSee('Gamma');
});
