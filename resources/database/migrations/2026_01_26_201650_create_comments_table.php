<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * This creates the 'comments' table in your database.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            // This links the comment to the specific Rattan furniture item
            // 'onDelete(cascade)' means if you delete the chair, the comments are deleted too.
            $table->foreignId('furniture_id')->constrained('furniture')->onDelete('cascade');

            $table->string('customer_name');
            $table->text('comment');
            $table->text('admin_reply')->nullable(); // For your responses later
            $table->timestamps(); // Records 'created_at' and 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     * This removes the table if you ever need to rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
