<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('project_id')->nullable()->constrained()->cascadeOnDelete();
            $table->index(['project_id', 'priority']);
        });

        // Keep tasks created during the tutorial by putting them in one project.
        if (DB::table('tasks')->exists()) {
            $projectId = DB::table('projects')->insertGetId([
                'name' => 'My first project',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $tasks = DB::table('tasks')->orderBy('priority')->orderBy('id')->get();

            foreach ($tasks as $index => $task) {
                DB::table('tasks')->where('id', $task->id)->update([
                    'project_id' => $projectId,
                    'priority' => $index + 1,
                ]);
            }
        }

        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('project_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex(['project_id', 'priority']);
            $table->dropConstrainedForeignId('project_id');
        });

        Schema::dropIfExists('projects');
    }
};
