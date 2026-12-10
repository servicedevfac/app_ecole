<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    private function sameTenantOrBypass(User $user, Payment $payment): bool
    {
        if ($user->can('plateforme.bypass_tenant')) {
            return true;
        }

        return (int) $user->ecole_id === (int) $payment->ecole_id;
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->can('paiements.view') && $this->sameTenantOrBypass($user, $payment);
    }

    public function create(User $user): bool
    {
        return $user->can('paiements.create');
    }

    public function delete(User $user, Payment $payment): bool
    {
        return $user->can('paiements.delete') && $this->sameTenantOrBypass($user, $payment);
    }
}
