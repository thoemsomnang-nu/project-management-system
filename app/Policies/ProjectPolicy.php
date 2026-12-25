<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Determine whether the user can view the project list.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    /**
     * Determine whether the user can view the project.
     */
    public function view(User $user, Project $project): bool
    {
        return $user->isAdmin() || $project->hasMember($user);
    }

    /**
     * Determine whether the user can create projects.
     */
    public function create(User $user): bool
    {
        return $user->role->isManagement();
    }

    /**
     * Determine whether the user can update the project.
     */
    public function update(User $user, Project $project): bool
    {
        return $user->isAdmin() || ($user->isProjectManager() && $project->hasMember($user));
    }

    /**
     * Determine whether the user can activate a draft project.
     */
    public function activate(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }

    /**
     * Determine whether the user can delete the project.
     */
    public function delete(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }

    /**
     * Determine whether the user can view the project's Sprints page.
     */
    public function viewSprints(User $user, Project $project): bool
    {
        return $this->view($user, $project) && $project->supportsSprints();
    }

    /**
     * Determine whether the user can create sprints in the project.
     */
    public function createSprint(User $user, Project $project): bool
    {
        return $this->update($user, $project) && $project->supportsSprints();
    }
}
