<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'slug',
        'description',
        'prix_mensuel',
        'prix_trimestriel',
        'prix_annuel',
        'devise',
        'duree_essai_jours',
        'limite_etudiants',
        'limite_enseignants',
        'limite_utilisateurs',
        'modules_inclus',
        'is_active',
        'ordre',
    ];

    protected $casts = [
        'prix_mensuel' => 'decimal:2',
        'prix_trimestriel' => 'decimal:2',
        'prix_annuel' => 'decimal:2',
        'modules_inclus' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Plan $plan) {
            if (empty($plan->slug)) {
                $baseSlug = Str::slug($plan->nom);
                $slug = $baseSlug;
                $counter = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }
                $plan->slug = $slug;
            }
        });
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function priceForCycle(string $cycle): float
    {
        return match ($cycle) {
            'mensuel' => (float) $this->prix_mensuel,
            'trimestriel' => (float) $this->prix_trimestriel,
            'annuel' => (float) $this->prix_annuel,
            default => 0.0,
        };
    }
}
