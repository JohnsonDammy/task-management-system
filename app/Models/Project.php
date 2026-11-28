<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = ['name'];

    public function tasks(): HasMany
    {
        // $project->tasks() starts a query for this project's tasks, in priority order.
        return $this->hasMany(Task::class)->orderBy('priority')->orderBy('id');
    }
}
