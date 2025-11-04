<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_project', function (Blueprint $table) {
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('project_id');

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->unique(['employee_id', 'project_id'], 'employee_project_unique');
        });

        // Migrate existing single project relation to pivot, if present
        $employees = DB::table('employees')->whereNotNull('project_id')->select('id', 'project_id')->get();
        foreach ($employees as $emp) {
            // Guard against duplicates
            $exists = DB::table('employee_project')
                ->where('employee_id', $emp->id)
                ->where('project_id', $emp->project_id)
                ->exists();

            if (! $exists) {
                DB::table('employee_project')->insert([
                    'employee_id' => $emp->id,
                    'project_id' => $emp->project_id,
                ]);
            }
        }

        // Drop the old foreign key and column if it exists
        if (Schema::hasColumn('employees', 'project_id')) {
            Schema::table('employees', function (Blueprint $table) {
                // Drop the constrained foreign id and the column
                $table->dropConstrainedForeignId('project_id');
            });
        }
    }

    public function down(): void
    {
        // Re-add the project_id column to employees (nullable)
        if (! Schema::hasColumn('employees', 'project_id')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete()->after('status');
                $table->index('project_id');
            });
        }

        // Try to restore a single project_id from pivot (first project per employee)
        $pairs = DB::table('employee_project')->select('employee_id', 'project_id')->get();
        $chosen = [];
        foreach ($pairs as $row) {
            if (! isset($chosen[$row->employee_id])) {
                $chosen[$row->employee_id] = $row->project_id;
            }
        }
        foreach ($chosen as $employeeId => $projectId) {
            DB::table('employees')->where('id', $employeeId)->update(['project_id' => $projectId]);
        }

        Schema::dropIfExists('employee_project');
    }
};

