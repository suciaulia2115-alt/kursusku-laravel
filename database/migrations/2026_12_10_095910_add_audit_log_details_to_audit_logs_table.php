<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('user_name')->default('System');
            $table->string('role')->nullable();

            $table->string('action', 20);
            $table->string('module', 50);
            $table->unsignedBigInteger('record_id')->nullable();

            $table->text('description');
            $table->ipAddress('ip_address')->nullable();

            $table->index(['module', 'action']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex(['module', 'action']);
            $table->dropIndex(['created_at']);

            $table->dropColumn([
                'user_id',
                'user_name',
                'role',
                'action',
                'module',
                'record_id',
                'description',
                'ip_address',
            ]);
        });
    }
};
