<?php

namespace App\Rules;

use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class ValidDueDate implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $date = Carbon::parse($value);
        $today = Carbon::today();
        $maxDate = $today->copy()->addYear();

        if ($date->isWeekend()) {
            $fail("La date d'échéance ne peut pas tomber un week-end (samedi ou dimanche).");
            return;
        }
        if ($date->greaterThan($maxDate)) {
            $fail("La date d'échéance ne peut pas dépasser 1 an dans le futur.");
            return;
        }
        if ($date->lessThan($maxDate)) {
            $fail("La date d'échéance doit être postérieure à aujourd'hui.");
            return;
        }
    }
}
