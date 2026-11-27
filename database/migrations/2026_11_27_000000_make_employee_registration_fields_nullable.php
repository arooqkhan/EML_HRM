<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Employee registration: every field except the login email/password is optional,
 * so these columns must accept NULL. Raw ALTERs are used because doctrine/dbal
 * (needed for ->change() on Laravel 10) is not installed.
 */
return new class extends Migration
{
    private array $columns = [
        'first_name'      => "VARCHAR(255)",
        'last_name'       => "VARCHAR(255)",
        'contact_email'   => "VARCHAR(255)",
        'gender'          => "ENUM('male','female','other')",
        'employee_id'     => "VARCHAR(255)",
        'department'      => "VARCHAR(255)",
        'designation'     => "VARCHAR(255)",
        'employee_status' => "VARCHAR(255)",
        'role'            => "VARCHAR(255)",
        'salary'          => "DOUBLE(8,2)",
        'salary_type'     => "VARCHAR(500)",
        'number'          => "VARCHAR(255)",
        'emgr_number'     => "VARCHAR(20)",
        'ninumber'        => "VARCHAR(20)",
        'address'         => "TEXT",
        'joining_date'    => "DATE",
        'work_shift'      => "VARCHAR(255)",
        'pension_status'  => "VARCHAR(100)",
    ];

    public function up(): void
    {
        foreach ($this->columns as $column => $type) {
            DB::statement("ALTER TABLE `employees` MODIFY `{$column}` {$type} NULL");
        }
    }

    public function down(): void
    {
        // Fails if rows with NULLs exist in these columns; fill them first.
        foreach ($this->columns as $column => $type) {
            DB::statement("ALTER TABLE `employees` MODIFY `{$column}` {$type} NOT NULL");
        }
    }
};
