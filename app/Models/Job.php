<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class Job
{
    public static function all(): array {
        return [
            ['id'=>1,
            'title'=>'Manager',
            'salary'=> '$56789'
            ],
            ['id'=>2,
            'title'=>'Programmer',
            'salary'=> '$50000'
            ],
            ['id'=>3,
            'title'=>'Plumber',
            'salary'=> '$5000'
            ]
        ];
    }

    public static function find(int $id): array{
        $job = Arr::first(static::all(), fn($job)=>$job['id']==$id);
        if(!$job){
            abort(404);
        }
        return $job;
    }
}
