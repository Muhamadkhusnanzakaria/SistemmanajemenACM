<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            // format nama: module.action -> contoh: employee.view, letter.approve
            $table->string('name')->unique();
            $table->string('module');   // employee, letter, request, invoice, project, asset, audit, dst
            $table->string('action');   // view, create, update, delete, approve
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
