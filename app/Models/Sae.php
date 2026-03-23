<?php

namespace App\Models;

use App\Enums\TypeUserEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Sae extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_sae',
        'nom_universite',
        'email_sae',
        'logo',
        'vision',
        'mission',
        'objectifs',
        'services',
        'description',
    ];
    public function getLogoUrlAttribute(): ?string
    {
        return $this->attributes['logo'] ? asset('storage/' . $this->attributes['logo']) : null;
    }


    //Relations

    public function typeSaes(): BelongsToMany
    {
        return $this->belongsToMany(TypeSae::class, 'sae_type_sae', 'sae_id', 'type_sae_id');
    }
    public function typeDocuments(): BelongsToMany
    {
        return $this->belongsToMany(TypeDocumentSae::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(DocumentsSae::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function coachs()
    {
        return $this->users()->where('type_user_id', '=', TypeUser::whereLibelle(TypeUserEnum::Coach->value)->first()?->id);
    }

    public function pendingCoachs(): HasMany
    {
        return $this->hasMany(User::class, 'requested_sae_id')->where('type_user_id', '=', TypeUser::whereLibelle(TypeUserEnum::Coach->value)->first()?->id);
    }

    public function allCoachsQuery()
    {
        $typeCoachId = TypeUser::whereLibelle(TypeUserEnum::Coach->value)->first()?->id;

        return User::query()
            ->where('type_user_id', $typeCoachId)
            ->where(function ($query) {
                $query->where('sae_id', $this->id)
                    ->orWhere('requested_sae_id', $this->id);
            });
    }

    public function allUsersQuery()
    {
        return User::query()
            ->where(function ($query) {
                $query->where('sae_id', $this->id)
                    ->orWhere('requested_sae_id', $this->id);
            });
    }

    /**
     * Les entrepreneurs qui sont du sae
     */
    public function entrepreneurs2(): HasMany
    {
        return $this->hasMany(Entrepreneur::class, );
    }

    public function formulaires(): HasMany
    {
        return $this->hasMany(Form::class);
    }

    public function entrepreneurs(): BelongsToMany
    {
        return $this->belongsToMany(Entrepreneur::class, 'sae_entrepreneur', 'sae_id', 'entrepreneur_id')
            ->withPivot(['rejoint_le'])
            ->withTimestamps();
    }

    public function allEntrepreneursQuery()
    {
        return Entrepreneur::query()
            ->where(function ($query) {
                $query->where('sae_id', $this->id)
                    ->orWhere('requested_sae_id', $this->id);
            });
    }

    public function programmeAccompagnements()
    {
        return $this->hasMany(ProgrammeAccompagnement::class);
    }

    public function projets()
    {
        return $this->belongsToMany(Projet::class);
    }

    public function evenements(): HasMany
    {
        return $this->hasMany(Evenement::class);
    }

    public function activites(): HasMany
    {
        return $this->hasMany(Activite::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
    public function cours()
    {
        return $this->hasMany(Cour::class);
    }


    // Users ayant cette SAE comme secondaire
    public function usersSecondaires()
    {
        return $this->belongsToMany(User::class, 'sae_user')
            ->withPivot(['role', 'date_debut', 'date_fin', 'is_active'])
            ->withTimestamps();
    }


    // TOUS les users (principaux + secondaires)
    public function tousLesUsers()
    {
        $principaux = $this->users;
        $secondaires = $this->usersSecondaires;

        return $principaux->concat($secondaires)->unique('id');
    }

    // Tous les coaches (principal + secondaires)
    public function tousLesCoaches()
    {
        return $this->tousLesUsers()->filter(function ($user) {
            return $user->type_user_id == TypeUserEnum::Coach; // ou votre logique
        });
    }

    //Methodes utiles
    public function programmeAccompagnementActifs()
    {
        return $this->programmeAccompagnements()->where('etat_de_fermeture', false);
    }

    /**
     * Retourne les formulaires actifs et dont la date de clôture est future ou non définie
     */
    public function formulairesActifs()
    {
        return $this->formulaires()->actifsOuverts();
    }


    // Observer
    protected static function booted()
    {
        static::updating(function ($sae) {
            if ($sae->isDirty('logo')) {
                $oldLogo = $sae->getOriginal('logo');

                if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }
            }
        });

        static::deleting(function ($sae) {
            // 1. Supprimer le logo
            if ($sae->logo && Storage::disk('public')->exists($sae->logo)) {
                Storage::disk('public')->delete($sae->logo);
            }

            // 2. Supprimer les relations directes (HasMany)
            // Utiliser each() pour déclencher les événements deleting des modèles enfants si nécessaire (ex: suppression de fichiers)

            $sae->documents()->each(function ($document) {
                $document->delete();
            });

            $sae->formulaires()->each(function ($form) {
                $form->delete();
            });

            $sae->programmeAccompagnements()->each(function ($programme) {
                $programme->delete();
            });

            $sae->evenements()->each(function ($evenement) {
                $evenement->delete();
            });

            $sae->activites()->each(function ($activite) {
                $activite->delete();
            });

            $sae->posts()->each(function ($post) {
                $post->delete();
            });

            $sae->cours()->each(function ($cour) {
                $cour->delete();
            });

            $sae->users()->each(function ($user) {
                $user->delete();
            });

            // 3. Détacher les relations ManyToMany
            $sae->typeSaes()->detach();
            $sae->typeDocuments()->detach();
            $sae->entrepreneurs()->detach();
            $sae->projets()->detach();
        });
    }
}
