<?php

namespace App\Models;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Enums\ProjectStatus;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'key',
    'name',
    'objective',
    'team_size',
    'duration_weeks',
    'has_external_customer',
    'has_contract',
    'criticality',
    'suggested_profile',
    'profile',
    'status',
    'created_by',
    'activated_at',
])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'team_size' => 'integer',
            'duration_weeks' => 'integer',
            'has_external_customer' => 'boolean',
            'has_contract' => 'boolean',
            'criticality' => ProjectCriticality::class,
            'suggested_profile' => ProjectProfile::class,
            'profile' => ProjectProfile::class,
            'status' => ProjectStatus::class,
            'activated_at' => 'datetime',
        ];
    }

    /**
     * Get the user who created the project.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the users assigned to the project.
     *
     * @return BelongsToMany<User, $this>
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * Scope projects visible to the given user.
     *
     * @param  Builder<Project>  $query
     * @return Builder<Project>
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->whereHas('members', function (Builder $memberQuery) use ($user): void {
            $memberQuery->whereKey($user->id);
        });
    }

    /**
     * Determine whether the project belongs to the given user.
     */
    public function hasMember(User $user): bool
    {
        if ($this->relationLoaded('members')) {
            return $this->members->contains('id', $user->id);
        }

        return $this->members()->whereKey($user->id)->exists();
    }

    public function isDraft(): bool
    {
        return $this->status === ProjectStatus::Draft;
    }

    public function isActive(): bool
    {
        return $this->status === ProjectStatus::Active;
    }

    public function supportsSprints(): bool
    {
        return $this->profile->supportsSprints();
    }
}
