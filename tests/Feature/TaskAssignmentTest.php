<?php

use App\Livewire\ChatBubble;
use App\Livewire\PostCreate;
use App\Livewire\StatusBoard;
use App\Livewire\TaskBell;
use App\Models\Post;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->boss = User::factory()->create(['role' => 'boss']);
    $this->alice = User::factory()->create(['name' => 'Alice']);
    $this->bob = User::factory()->create(['name' => 'Bob']);
});

test('boss assigns an urgent task that arrives as new for the employee', function () {
    Livewire::actingAs($this->boss)->test(PostCreate::class)
        ->set('title', 'Fix invoice')->set('body', 'Today')->set('assignee', $this->alice->id)->set('priority', 'urgent')
        ->call('save')->assertHasNoErrors();

    $task = Post::firstWhere('title', 'Fix invoice');
    expect($task->user_id)->toBe($this->alice->id)
        ->and($task->priority)->toBe('urgent')
        ->and($task->status)->toBe('todo')
        ->and($task->seen_at)->toBeNull();

    Livewire::actingAs($this->alice)->test(TaskBell::class)->assertSee('Fix invoice');
    Livewire::actingAs($this->alice)->test(StatusBoard::class)->assertSee('Fix invoice')->assertSee('Urgent')->assertSee('New');
});

test('an employee cannot assign a task to someone else', function () {
    Livewire::actingAs($this->alice)->test(PostCreate::class)
        ->set('title', 'Mine')->set('body', 'x')->set('assignee', $this->bob->id)->call('save');

    expect(Post::firstWhere('title', 'Mine'))->user_id->toBe($this->alice->id);
});

test('employees only see their own tasks, bosses see all', function () {
    Post::create(['title' => 'For Alice', 'body' => 'x', 'user_id' => $this->alice->id]);
    Post::create(['title' => 'For Bob', 'body' => 'x', 'user_id' => $this->bob->id]);

    Livewire::actingAs($this->alice)->test(StatusBoard::class)->assertSee('For Alice')->assertDontSee('For Bob');
    Livewire::actingAs($this->boss)->test(StatusBoard::class)->assertSee('For Alice')->assertSee('For Bob');
});

test('opening a task or the bell clears the new state, and others cannot touch it', function () {
    $task = Post::create(['title' => 'Look', 'body' => 'x', 'user_id' => $this->alice->id]);

    Livewire::actingAs($this->bob)->test(StatusBoard::class)->call('markSeen', $task->id);
    expect($task->fresh()->seen_at)->toBeNull();

    Livewire::actingAs($this->alice)->test(StatusBoard::class)->call('markSeen', $task->id);
    expect($task->fresh()->seen_at)->not->toBeNull();

    $other = Post::create(['title' => 'Other', 'body' => 'x', 'user_id' => $this->alice->id]);
    Livewire::actingAs($this->alice)->test(TaskBell::class)->call('markAllSeen');
    expect($other->fresh()->seen_at)->not->toBeNull();
});

test('group chat is shared and direct messages stay private', function () {
    Livewire::actingAs($this->alice)->test(ChatBubble::class)->set('body', 'hello all')->call('send');
    Livewire::actingAs($this->alice)->test(ChatBubble::class)->call('select', $this->bob->id)->set('body', 'secret')->call('send');

    Livewire::actingAs($this->bob)->test(ChatBubble::class)->assertSee('hello all')
        ->call('select', $this->alice->id)->assertSee('secret');
    Livewire::actingAs($this->boss)->test(ChatBubble::class)->assertSee('hello all')->assertDontSee('secret')
        ->call('select', $this->alice->id)->assertDontSee('secret');
});
