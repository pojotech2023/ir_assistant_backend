<?php

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TopicSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Misconduct', 'Dismissal', 'Domestic Inquiry', 'Attendance', 'Retrenchment', 'Constructive Dismissal'] as $name) {
            Topic::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['title' => $name]
            );
        }
    }
}
