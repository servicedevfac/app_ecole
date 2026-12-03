<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ecole extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_etablissement',
        'nom',
        'nom_responsable',
        'slug',
        'email',
        'telephone',
        'adresse',
        'logo',
        'plan',
        'limite_etudiants',
        'is_active',
        'stripe_id',
        'trial_ends_at',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'trial_ends_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ecole) {
            $ecole->slug = $ecole->slug ?? Str::slug($ecole->nom);
            if (empty($ecole->code_etablissement)) {
                $ecole->code_etablissement = self::generateUniqueCode();
            }
        });
    }

    /**
     * Génère un identifiant unique immuable de type ECO-YYYY-0001.
     */
    public static function generateUniqueCode(): string
    {
        $year = now()->format('Y');
        $nextNumber = (int) (static::max('id') ?? 0) + 1;

        do {
            $candidate = 'ECO-' . $year . '-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $exists = static::where('code_etablissement', $candidate)->exists();
            $nextNumber++;
        } while ($exists);

        return $candidate;
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Les utilisateurs appartenant à cette école.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Les étudiants inscrits dans cette école.
     */
    public function etudiants()
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Les classes de cette école.
     */
    public function classes()
    {
        return $this->hasMany(Classe::class);
    }

    /**
     * Les matières enseignées dans cette école.
     */
    public function matieres()
    {
        return $this->hasMany(Matiere::class);
    }

    /**
     * Les inscriptions enregistrées dans cette école.
     */
    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }

    /**
     * Les enseignants rattachés à cette école.
     */
    public function enseignants()
    {
        return $this->hasMany(Enseignant::class);
    }

    /**
     * Les factures émises par cette école.
     */
    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    public function ecolePayments()
    {
        return $this->hasMany(EcolePayment::class, 'ecole_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'ecole_id');
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class, 'ecole_id')->latestOfMany();
    }

    public function effectiveStudentLimit(): ?int
    {
        $subscription = $this->activeSubscription;
        if ($subscription && $subscription->plan) {
            return $subscription->plan->limite_etudiants;
        }

        return $this->limite_etudiants;
    }
}
