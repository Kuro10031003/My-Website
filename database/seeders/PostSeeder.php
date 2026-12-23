<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // remove the earlier demo employees (and their tasks) from the first version of this seeder
        $old = User::whereIn('email', ['alice@example.com', 'ben@example.com'])->pluck('id');
        Post::whereIn('user_id', $old)->delete();
        User::whereIn('id', $old)->delete();

        // 1 boss + 2 employees, all with password "password"
        $make = function (string $name, string $email, string $role) {
            $user = User::firstOrCreate(['email' => $email], ['name' => $name, 'password' => 'password']);
            $user->forceFill(['role' => $role])->save(); // role is not mass-assignable on purpose

            return $user;
        };
        $boss = $make('Boss', 'boss@gmail.com', 'boss');
        $e1 = $make('Employee 1', 'employee1@gmail.com', 'employee');
        $e2 = $make('Employee 2', 'employee2@gmail.com', 'employee');

        // [owner, title, body, status, priority, created_at, new?]  — each employee gets different tasks
        $tasks = [
            [$e1, 'Design login page', 'Sketch the layout and pick colours.', 'done', 'normal', '2026-10-05', false],
            [$e1, 'Build landing page', 'Hero section, features and a login button.', 'doing', 'urgent', '2026-12-20', false],
            [$e1, 'Fix mobile menu', 'The sidebar overlaps the content on phones.', 'todo', 'urgent', '2026-12-21', true],
            [$e1, 'Write README', 'Add screenshots and setup steps.', 'todo', 'normal', '2026-12-19', true],
            [$e1, 'Pick brand colours', 'Older task to test the year filter.', 'done', 'normal', '2025-12-15', false],
            [$e1, 'Logo variations', 'Export the logo in 3 sizes.', 'doing', 'normal', '2026-11-25', false],

            [$e2, 'Set up database', 'Create tables and run migrations.', 'done', 'normal', '2026-10-18', false],
            [$e2, 'Add search to posts', 'Filter the tasks table by title.', 'todo', 'normal', '2026-12-17', false],
            [$e2, 'Deploy website', 'Put the site online for the portfolio.', 'todo', 'urgent', '2026-12-21', true],
            [$e2, 'Backup script', 'Daily backup of the database.', 'doing', 'urgent', '2026-12-18', false],
            [$e2, 'Learn Pest testing', 'Older task to test the year filter.', 'doing', 'normal', '2025-09-10', false],
            [$e2, 'Write project proposal', 'Draft goals, scope and timeline.', 'done', 'normal', '2026-11-02', false],
        ];

        foreach ($tasks as [$owner, $title, $body, $status, $priority, $date, $isNew]) {
            // updateOrCreate by title so running the seeder twice does not duplicate rows
            Post::updateOrCreate(['title' => $title], [
                'body' => $body,
                'status' => $status,
                'priority' => $priority,
                'user_id' => $owner->id,
                'assigned_by' => $boss->id,
                'seen_at' => $isNew ? null : now(),
            ])->forceFill(['created_at' => $date])->save();
        }
    }
}
