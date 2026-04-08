<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSaeIdInTypeDocumentSaesTable extends Migration
{
    public function up(): void
    {
        Schema::table('type_document_saes', function (Blueprint $table) {
            if (! Schema::hasColumn('type_document_saes', 'sae_id')) {
                $table->foreignIdFor(\App\Models\Sae::class)->after('id')->constrained()->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('type_document_saes', function (Blueprint $table) {
            //
        });
    }
}
