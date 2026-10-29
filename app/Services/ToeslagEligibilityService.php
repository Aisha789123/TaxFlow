<?php

namespace App\Services;

use App\Models\User;

class ToeslagEligibilityService
{
    /**
     * Approximate 2024 toetsingsinkomen grenzen, gebruikt als indicatie.
     */
    private const ZORGTOESLAG_SINGLE_LIMIT = 37496;

    private const ZORGTOESLAG_PARTNER_LIMIT = 47368;

    private const HUURTOESLAG_SINGLE_LIMIT = 31175;

    private const HUURTOESLAG_MULTI_LIMIT = 33748;

    /**
     * @return array<string, array{status: string, message: string}>
     */
    public function evaluate(User $user): array
    {
        return [
            'huurtoeslag' => $this->evaluateHuurtoeslag($user),
            'zorgtoeslag' => $this->evaluateZorgtoeslag($user),
            'kinderopvangtoeslag' => $this->evaluateKinderopvangtoeslag($user),
        ];
    }

    private function evaluateZorgtoeslag(User $user): array
    {
        $income = $this->householdIncome($user);

        if ($income === null) {
            return $this->incomplete();
        }

        $limit = $user->has_partner ? self::ZORGTOESLAG_PARTNER_LIMIT : self::ZORGTOESLAG_SINGLE_LIMIT;

        return $income <= $limit
            ? $this->eligible($this->incomeMessage($income, $limit, true))
            : $this->notEligible($this->incomeMessage($income, $limit, false));
    }

    private function evaluateHuurtoeslag(User $user): array
    {
        $income = $this->householdIncome($user);

        if ($income === null) {
            return $this->incomplete();
        }

        $limit = $this->isMultiPersonHousehold($user) ? self::HUURTOESLAG_MULTI_LIMIT : self::HUURTOESLAG_SINGLE_LIMIT;

        if ($income > $limit) {
            return $this->notEligible($this->incomeMessage($income, $limit, false));
        }

        return $this->possiblyEligible(
            $this->incomeMessage($income, $limit, true).' De uiteindelijke hoogte hangt ook af van uw huurprijs.'
        );
    }

    private function evaluateKinderopvangtoeslag(User $user): array
    {
        $children = (int) $user->number_of_children;

        if ($children < 1) {
            return $this->notEligible('U heeft geen kinderen opgegeven bij Mijn gegevens.');
        }

        return $this->possiblyEligible(sprintf(
            'U heeft %d kind%s opgegeven. De hoogte hangt af van het aantal opvanguren en uw inkomen.',
            $children,
            $children === 1 ? '' : 'eren'
        ));
    }

    private function householdIncome(User $user): ?float
    {
        if ($user->annual_income === null) {
            return null;
        }

        $income = (float) $user->annual_income;

        if ($user->has_partner && $user->partner_income !== null) {
            $income += (float) $user->partner_income;
        }

        return $income;
    }

    private function isMultiPersonHousehold(User $user): bool
    {
        return $user->has_partner || (int) $user->number_of_children > 0;
    }

    private function incomeMessage(float $income, float $limit, bool $underLimit): string
    {
        return sprintf(
            'Uw toetsingsinkomen (€%s) ligt %s de grens van €%s.',
            number_format($income, 0, ',', '.'),
            $underLimit ? 'onder' : 'boven',
            number_format($limit, 0, ',', '.')
        );
    }

    private function eligible(string $message): array
    {
        return ['status' => 'in_aanmerking', 'message' => $message];
    }

    private function possiblyEligible(string $message): array
    {
        return ['status' => 'mogelijk_in_aanmerking', 'message' => $message];
    }

    private function notEligible(string $message): array
    {
        return ['status' => 'niet_in_aanmerking', 'message' => $message];
    }

    private function incomplete(): array
    {
        return [
            'status' => 'onvolledig',
            'message' => 'Vul uw jaarinkomen in bij Mijn gegevens om deze check uit te voeren.',
        ];
    }
}
