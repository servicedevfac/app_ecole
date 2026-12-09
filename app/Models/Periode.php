<?php

namespace App\Models;

use App\Traits\BelongsToEcole;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    use BelongsToEcole;
    protected $fillable = [
        'nom',
        'type',
        'date_debut',
        'date_fin',
        'annee_scolaire_id',
        'status',
        'ecole_id',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $periode) {
            if ($periode->status === 'ouvert' && $periode->estExpiree()) {
                $periode->status = 'fermé';
            }
        });
    }

    public function estExpiree(): bool
    {
        if (empty($this->date_fin)) {
            return false;
        }

        return Carbon::parse($this->date_fin)->startOfDay()->lte(Carbon::today());
    }

    public function estFermee(): bool
    {
        return $this->status === 'fermé' || $this->estExpiree();
    }

    /**
     * Ferme en base les périodes dont la date de fin est atteinte ou dépassée.
     */
    public static function fermerPeriodesExpirees(?int $ecoleId = null, bool $allTenants = false): int
    {
        if ($allTenants) {
            $query = static::withoutGlobalScopes();
        } elseif ($ecoleId !== null) {
            $query = static::withoutGlobalScopes()->where('ecole_id', $ecoleId);
        } else {
            $query = static::query();
        }

        return $query
            ->where('status', 'ouvert')
            ->whereDate('date_fin', '<=', Carbon::today()->toDateString())
            ->update(['status' => 'fermé']);
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(Annee_scolaire::class, 'annee_scolaire_id');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }
}
