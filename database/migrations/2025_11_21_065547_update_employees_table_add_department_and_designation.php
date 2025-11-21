<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
       Schema::table('employees', function (Blueprint $table) {
    $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('designation_id')->nullable()->constrained()->nullOnDelete();

    $table->dropColumn('department'); // remove old string column
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
