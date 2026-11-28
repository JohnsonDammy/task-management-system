<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    // Fields allowed when calling Task::create() or $task->update().
    protected $fillable = ['name', 'priority'];

    public function project(): BelongsTo
    {
        // Each task belongs to one project through its project_id column.
        return $this->belongsTo(Project::class);
    }
}
