<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\matches;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
//    protected $fillable = [
//        'name',
//        'email',
//        'password',
//    ];

    protected $guarded = [];

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'saes') {
            return true;
        }

        if ($panel->getId() === 'admin') {
            return true;
        }

        if ($panel->getId() === 'coachs') {
            return true;
        }
        if ($panel->getId() === 'entrepreneur') {
            return true;
        }

        return false;
    }

//    public function getPanel()
//    {
//        return matches()
//    }

    public function typeUser(): BelongsTo
    {
        return $this->belongsTo(TypeUser::class);
    }


    public function sae(): BelongsTo
    {
        return $this->belongsTo(Sae::class);

    }

    public function opportunites(): HasMany
    {
        return $this->hasMany(Opportunite::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function projets(): BelongsToMany
    {
        return $this->belongsToMany(Projet::class, 'projet_user', 'user_id', 'projet_id')->withPivot(['id']);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'statut_approbation' => 'boolean',
        ];
    }
}
