<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('companies')) {
            Schema::create('companies', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('status')->default(1);
                $table->integer('verify')->default(0);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->integer('imported')->default(0);
                $table->timestamps();
            });
        } else {
            Schema::table('companies', function (Blueprint $table) {
                if (!Schema::hasColumn('companies', 'verify')) {
                    $table->integer('verify')->default(0)->after('status');
                }
                if (!Schema::hasColumn('companies', 'created_by')) {
                    $table->unsignedBigInteger('created_by')->nullable()->after('verify');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
