<?php

namespace App\Models;

use App\Enums\NiveauAccompagnementEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cour extends Model
{
    use HasFactory;

    protected $table = 'cours';

    protected $fillable = [
        'nom_du_cours',
        'resume_du_cours',
        'sae_id',
        'est_public',
        'lien_video',
        'etape_accompagnement',
    ];

    protected function casts(): array
    {
        return [
            //            'ressources_du_cours' => 'array',
            'est_public' => 'boolean',
            'etape_accompagnement' => NiveauAccompagnementEnum::class,
        ];
    }

    public function ressources(): HasMany
    {
        return $this->hasMany(RessourceCour::class, 'cour_id', 'id');
    }

    public function sae()
    {
        return $this->belongsTo(Sae::class);
    }

    /**
     * Extrait l'ID de la vidéo YouTube à partir du lien_video.
     */
    public function getYoutubeVideoId(): ?string
    {
        if (empty($this->lien_video)) {
            return null;
        }

        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';

        if (preg_match($pattern, $this->lien_video, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Génère l'URL d'intégration (embed) pour l'iframe.
     */
    public function getYoutubeEmbedUrl(): ?string
    {
        $id = $this->getYoutubeVideoId();

        return $id ? "https://www.youtube.com/embed/{$id}" : null;
    }

    /**
     * Génère l'URL de la miniature (thumbnail) de la vidéo.
     */
    public function getYoutubeThumbnailUrl(): ?string
    {
        $id = $this->getYoutubeVideoId();

        return $id ? "https://img.youtube.com/vi/{$id}/0.jpg" : null;
    }
}
