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
        Schema::create('internships', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained(table: 'students', column: 'studentid')
                ->onDelete('cascade');

            $table->foreignId('company_id')
                ->constrained(table: 'companies', column: 'companyid')
                ->onDelete('cascade');

            $table->foreignId('status_id')
                ->nullable()
                ->constrained(table: 'application_statuses', column: 'statusid')
                ->onDelete('set null');

            $table->decimal('expected_salary', 10, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();
        });



    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internships');
    }
};
