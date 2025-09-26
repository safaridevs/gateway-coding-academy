<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
  public function up(): void
{
    Schema::table('enrollments', function (Blueprint $table) {
        if (Schema::hasColumn('enrollments', 'email')) {
            $table->dropColumn('email');
        }
        if (Schema::hasColumn('enrollments', 'parent_name')) {
            $table->dropColumn('parent_name');
        }
        if (Schema::hasColumn('enrollments', 'phone')) {
            $table->dropColumn('phone');
        }
    });
}

public function down(): void
{
    Schema::table('enrollments', function (Blueprint $table) {
        $table->string('email')->nullable();
        $table->string('parent_name')->nullable();
        $table->string('phone')->nullable();
    });
}


    
};
