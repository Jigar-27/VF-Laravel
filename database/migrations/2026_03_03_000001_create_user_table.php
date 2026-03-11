<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table): void {
            $table->increments('u_id');
            $table->string('name');
            $table->string('mobile_no', 15)->unique();
            $table->string('password');
            $table->string('role', 25)->comment('1=admin, 2=employee, 3=customer, 4=workpartner, 5=supplier');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
