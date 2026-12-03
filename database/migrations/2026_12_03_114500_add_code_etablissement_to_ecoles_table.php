<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ecoles', function (Blueprint $table) {
            $table->string('code_etablissement', 30)->nullable()->unique()->after('id');
        });

        $ecoles = DB::table('ecoles')->orderBy('id')->get(['id', 'created_at', 'code_etablissement']);
        foreach ($ecoles as $ecole) {
            if (empty($ecole->code_etablissement)) {
                $year = Carbon::parse($ecole->created_at ?? now())->format('Y');
                $code = 'ECO-' . $year . '-' . str_pad((string) $ecole->id, 4, '0', STR_PAD_LEFT);
                DB::table('ecoles')->where('id', $ecole->id)->update(['code_etablissement' => $code]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('ecoles', function (Blueprint $table) {
            $table->dropUnique(['code_etablissement']);
            $table->dropColumn('code_etablissement');
        });
    }
};
