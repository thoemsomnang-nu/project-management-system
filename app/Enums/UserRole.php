<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case ProjectManager = 'project_manager';
    case ProductOwner = 'product_owner';
    case Developer = 'developer';
    case Qa = 'qa';

    /**
     * Get the human-readable display label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::ProjectManager => 'Project Manager',
            self::ProductOwner => 'Product Owner',
            self::Developer => 'Developer',
            self::Qa => 'QA',
        };
    }

    /**
     * Determine whether the role can manage projects and sprints.
     */
    public function isManagement(): bool
    {
        return in_array($this, [self::Admin, self::ProjectManager], true);
    }
}
