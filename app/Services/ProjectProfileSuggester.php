<?php

namespace App\Services;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;

class ProjectProfileSuggester
{
    /**
     * Suggest a project profile from the project's characteristics.
     */
    public function suggest(
        int $teamSize,
        int $durationWeeks,
        bool $hasExternalCustomer,
        bool $hasContract,
        ProjectCriticality $criticality,
    ): ProjectProfile {
        if ($hasExternalCustomer || $hasContract || $criticality === ProjectCriticality::High) {
            return ProjectProfile::Formal;
        }

        if ($teamSize <= 3 && $durationWeeks <= 6) {
            return ProjectProfile::Lite;
        }

        return ProjectProfile::Standard;
    }

    /**
     * Explain why a particular profile was suggested for the given inputs.
     */
    public function explain(
        int $teamSize,
        int $durationWeeks,
        bool $hasExternalCustomer,
        bool $hasContract,
        ProjectCriticality $criticality,
    ): string {
        $formalReasons = [];

        if ($hasExternalCustomer) {
            $formalReasons[] = 'external customer';
        }

        if ($hasContract) {
            $formalReasons[] = 'contract';
        }

        if ($criticality === ProjectCriticality::High) {
            $formalReasons[] = 'high criticality';
        }

        if ($formalReasons !== []) {
            return 'Suggested Formal because the project involves: '.implode(', ', $formalReasons).'.';
        }

        if ($teamSize <= 3 && $durationWeeks <= 6) {
            return 'Suggested Lite because team size is 3 or fewer and duration is 6 weeks or less.';
        }

        return 'Suggested Standard because it exceeds Lite limits without Formal triggers.';
    }
}
