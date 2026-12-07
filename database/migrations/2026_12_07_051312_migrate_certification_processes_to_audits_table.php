<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('certification_processes', function (Blueprint $table): void {
            $table->foreignId('audit_id')->nullable()->after('id');
        });

        DB::table('certification_processes')->orderBy('id')->each(function (object $process): void {
            $scopes = $process->category === 'hulu' ? ['hulu', 'hulu_pekebun'] : [$process->category === 'bio' ? 'bioenergi' : $process->category];
            $auditId = DB::table('audits')->where('company_id', $process->company_id)->whereIn('ruang_lingkup', $scopes)->latest()->value('id');
            if ($auditId) {
                DB::table('certification_processes')->where('id', $process->id)->update(['audit_id' => $auditId]);
            }
        });

        DB::table('certification_processes')->whereNull('audit_id')->delete();
        Schema::table('certification_processes', function (Blueprint $table): void {
            $table->dropUnique('certification_processes_company_id_category_unique');
            $table->dropForeign(['company_id']);
            $table->dropColumn('company_id');
            $table->foreign('audit_id')->references('id')->on('audits')->cascadeOnDelete();
            $table->unique(['audit_id', 'category']);
            $table->index('audit_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certification_processes', function (Blueprint $table): void {
            $table->dropUnique('certification_processes_audit_id_category_unique');
            $table->dropForeign(['audit_id']);
            $table->dropIndex(['audit_id']);
            $table->foreignId('company_id')->nullable();
        });

        DB::table('certification_processes')->orderBy('id')->each(function (object $process): void {
            $companyId = DB::table('audits')->where('id', $process->audit_id)->value('company_id');
            DB::table('certification_processes')->where('id', $process->id)->update(['company_id' => $companyId]);
        });
        Schema::table('certification_processes', function (Blueprint $table): void {
            $table->dropColumn('audit_id');
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            $table->unique(['company_id', 'category']);
        });
    }
};
