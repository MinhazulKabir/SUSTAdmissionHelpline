<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transportations', function (Blueprint $table): void {
            $table->id();
            $table->string('source');
            $table->string('middle_point')->nullable();
            $table->string('destination');
            $table->string('cost', 64)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['source', 'destination']);
            $table->index('deleted_at');
        });

        Schema::create('associations', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->string('district')->nullable()->index();
            $table->text('description');
            $table->timestamps();
            $table->softDeletes();

            $table->index('deleted_at');
        });

        Schema::create('hotels', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->string('address')->nullable();
            $table->string('phone', 64)->nullable();
            $table->text('description');
            $table->timestamps();
            $table->softDeletes();

            $table->index('deleted_at');
        });

        Schema::create('restaurants', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->string('address')->nullable();
            $table->string('phone', 64)->nullable();
            $table->text('description');
            $table->timestamps();
            $table->softDeletes();

            $table->index('deleted_at');
        });

        Schema::create('emergency_infos', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('category', 64)->nullable()->index();
            $table->string('phone', 64)->nullable();
            $table->text('description');
            $table->timestamps();
            $table->softDeletes();

            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_infos');
        Schema::dropIfExists('restaurants');
        Schema::dropIfExists('hotels');
        Schema::dropIfExists('associations');
        Schema::dropIfExists('transportations');
    }
};
