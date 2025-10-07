<?php

use App\Models\Sae;
use App\Models\TypeDocumentSae;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('documents_saes', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Sae::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class)->nullable()->constrained('users')->nullOnDelete();
            $table->foreignIdFor(TypeDocumentSae::class)->constrained('type_document_saes')->cascadeOnDelete();
            $table->string('titre_document');
            $table->string('chemin_document');
            $table->string('text_du_lien')->nullable();
            $table->longText('lien_drive')->nullable();
            $table->boolean('est_public')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents_saes');
    }
};
