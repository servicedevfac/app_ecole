<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    public const GRACE_PERIOD_DAYS = 10;

    public const STATUS_TRIAL = 'trial';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_PAST_DUE = 'past_due';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'ecole_id',
        'plan_id',
        'statut',
        'cycle_facturation',
        'montant',
        'starts_at',
        'ends_at',
        'trial_ends_at',
        'grace_ends_at',
        'cancelled_at',
        'notes',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'grace_ends_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function ecole()
    {
        return $this->belongsTo(Ecole::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function payments()
    {
        return $this->hasMany(EcolePayment::class);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('statut', [self::STATUS_ACTIVE, self::STATUS_TRIAL])
            ->where('ends_at', '>=', now());
    }

    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->whereIn('statut', [self::STATUS_ACTIVE, self::STATUS_TRIAL, self::STATUS_PAST_DUE])
            ->whereBetween('ends_at', [now()->subDays(self::GRACE_PERIOD_DAYS), now()->addDays($days)]);
    }

    public function scopeInGracePeriod($query)
    {
        return $query->where('statut', self::STATUS_PAST_DUE)
            ->orWhere(function ($sub) {
                $sub->whereIn('statut', [self::STATUS_ACTIVE, self::STATUS_TRIAL])
                    ->where('ends_at', '<', now())
                    ->where('grace_ends_at', '>=', now());
            });
    }

    public function isInGracePeriod(): bool
    {
        return in_array($this->statut, [self::STATUS_ACTIVE, self::STATUS_TRIAL, self::STATUS_PAST_DUE], true)
            && $this->ends_at
            && $this->ends_at->isPast()
            && $this->grace_ends_at
            && $this->grace_ends_at->isFuture();
    }

    public function isBlocked(): bool
    {
        if (in_array($this->statut, [self::STATUS_CANCELLED, self::STATUS_EXPIRED], true)) {
            return true;
        }

        if ($this->grace_ends_at) {
            return $this->grace_ends_at->isPast();
        }

        return $this->ends_at ? $this->ends_at->isPast() : false;
    }

    public function isExpiringWarning(int $days = 7): bool
    {
        if ($this->isBlocked() || !$this->ends_at || $this->ends_at->isPast()) {
            return false;
        }

        return now()->diffInDays($this->ends_at, false) <= $days;
    }

    public function daysRemaining(): int
    {
        if (!$this->ends_at) {
            return 0;
        }

        return max(0, (int) now()->startOfDay()->diffInDays($this->ends_at->copy()->startOfDay(), false));
    }

    public function graceDaysRemaining(): int
    {
        if (!$this->grace_ends_at) {
            return 0;
        }

        return max(0, (int) now()->startOfDay()->diffInDays($this->grace_ends_at->copy()->startOfDay(), false));
    }

    public function statusLabel(): string
    {
        if ($this->isBlocked() && !in_array($this->statut, [self::STATUS_CANCELLED], true)) {
            return 'Expiré';
        }

        if ($this->isInGracePeriod()) {
            return 'Période de grâce';
        }

        return match ($this->statut) {
            self::STATUS_TRIAL => 'Essai',
            self::STATUS_ACTIVE => 'Actif',
            self::STATUS_PAST_DUE => 'Période de grâce',
            self::STATUS_EXPIRED => 'Expiré',
            self::STATUS_CANCELLED => 'Annulé',
            default => ucfirst($this->statut),
        };
    }
}
