<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('suppliement', function (Blueprint $table): void {
            $table->increments('id');
            $table->unsignedInteger('u_id')->index();
            $table->string('good', 25);
            $table->integer('price');
            $table->string('quantity', 200);
            $table->date('date');
            $table->string('status')->default('Pending');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliement');
    }
};
