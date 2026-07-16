<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('thumbnail')->nullable();
            $table->enum('category', ['full-scholarship', 'partial-scholarship']);
            $table->text('description');
            $table->decimal('minimum_gpa', 3, 2)->nullable();
            $table->integer('quota')->nullable();
            $table->decimal('registration_fee',12,2)->default(0);
            $table->string('bank_name',100)->nullable();
            $table->string('account_number',50)->nullable();
            $table->string('account_name',150)->nullable();
            $table->date('registration_start');
            $table->date('registration_end');
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarships');
    }
};
