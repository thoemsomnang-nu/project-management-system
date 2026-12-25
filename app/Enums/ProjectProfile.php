<?php

namespace App\Enums;

enum ProjectProfile: string
{
    case Lite = 'lite';
    case Standard = 'standard';
    case Formal = 'formal';

    /**
     * Get the human-readable label for the project profile.
     */
    public function label(): string
    {
        return match ($this) {
            self::Lite => 'Lite',
            self::Standard => 'Standard',
            self::Formal => 'Formal',
        };
    }

    /**
     * Get a short summary describing when this profile fits best.
     */
    public function description(): string
    {
        return match ($this) {
            self::Lite => 'Streamlined workflow without sprints for small, short internal projects.',
            self::Standard => 'Full sprint-based workflow for typical team projects.',
            self::Formal => 'Full workflow with tighter governance for external, contracted, or high-criticality work.',
        };
    }

    /**
     * Determine whether projects with this profile show the Sprints page.
     */
    public function supportsSprints(): bool
    {
        return $this !== self::Lite;
    }
}
