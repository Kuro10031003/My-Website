<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // [title, body, status, created_at] — spread over months/years to try the filters
        $rows = [
            ['Design login page', 'Sketch the layout and pick colours.', 'done', '2026-10-05'],
            ['Set up database', 'Create tables and run migrations.', 'done', '2026-10-18'],
            ['Write project proposal', 'Draft goals, scope and timeline.', 'done', '2026-11-02'],
            ['Build posts page', 'Create, edit, show and delete posts.', 'done', '2026-12-18'],
            ['Dashboard board', 'Todo, Doing and Done lists with filters.', 'doing', '2026-12-21'],
            ['Add user accounts to posts', 'Each post belongs to the logged-in user.', 'doing', '2026-12-20'],
            ['Landing page', 'Replace the default welcome page.', 'doing', '2026-11-25'],
            ['Write README', 'Add screenshots and setup steps.', 'todo', '2026-12-19'],
            ['Add search to posts', 'Filter the posts table by title.', 'todo', '2026-12-17'],
            ['Deploy website', 'Put the site online for the portfolio.', 'todo', '2026-11-30'],
            ['Plan 2025 goals', 'Older task to test the year filter.', 'done', '2025-12-15'],
            ['Learn Tailwind basics', 'Older task to test the year filter.', 'doing', '2025-09-10'],
        ];

        foreach ($rows as [$title, $body, $status, $date]) {
            // updateOrCreate by title so running the seeder twice does not duplicate rows
            Post::updateOrCreate(['title' => $title], ['body' => $body, 'status' => $status])
                ->forceFill(['created_at' => $date])->save();
        }
    }
}
