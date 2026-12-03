<?php

namespace App\Models;


class Job
{
    //
    public static function all(): array
    {
        // Return all jobs from the database
        return [
            ['id' => 1, 'title' => 'Job 1', 'description' => 'Description for Job 1'],
            ['id' => 2, 'title' => 'Job 2', 'description' => 'Description for Job 2'],
            ['id' => 3, 'title' => 'Job 3', 'description' => 'Description for Job 3'],
        ];
    }
}
