<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['status_id']);
            $table->dropForeign(['created_by_id']);

            $table->foreign('status_id')->references('id')->on('task_statuses')->restrictOnDelete();
            $table->foreign('created_by_id')->references('id')->on('users')->restrictOnDelete();
        });

        Schema::table('label_task', function (Blueprint $table) {
            $table->dropForeign(['label_id']);

            $table->foreign('label_id')->references('id')->on('labels')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['status_id']);
            $table->dropForeign(['created_by_id']);

            $table->foreign('status_id')->references('id')->on('task_statuses')->cascadeOnDelete();
            $table->foreign('created_by_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('label_task', function (Blueprint $table) {
            $table->dropForeign(['label_id']);

            $table->foreign('label_id')->references('id')->on('labels')->cascadeOnDelete();
        });
    }
};
