<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('record_images', function (Blueprint $table): void {
            $table->id();
            $table->string('module')->index();
            $table->unsignedBigInteger('record_id')->index();
            $table->string('file_path', 500);
            $table->string('mime_type', 100)->default('image/jpeg');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('record_images');
    }
};
