<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained("users")->onDelete('cascade');
            $table->text("content")->nullable();
            $table->text("ip_address");
            $table->text("image_url")->nullable();
            $table->text("image_mime")->nullable();
            $table->json('drawing_data')->nullable();
            $table->enum("kind", ["doodle", "text", "both"]);
            $table->boolean("is_published")->default(false);
            $table->boolean("is_pinned")->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
