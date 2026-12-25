<?php

namespace Database\Seeders;

use App\Enums\ProjectCriticality;
use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Models\Project;
use App\Models\User;
use App\Services\ProjectProfileSuggester;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pm = User::query()->where('role', UserRole::ProjectManager)->first();
        $po = User::query()->where('role', UserRole::ProductOwner)->first();
        $developer = User::query()->where('role', UserRole::Developer)->first();
        $qa = User::query()->where('role', UserRole::Qa)->first();

        if ($pm === null) {
            return;
        }

        $suggester = app(ProjectProfileSuggester::class);

        $projects = [
            [
                'key' => 'TMP',
                'name' => 'Team Mobile Prototype',
                'objective' => 'Validate a lightweight mobile companion prototype for internal team feedback.',
                'team_size' => 3,
                'duration_weeks' => 4,
                'has_external_customer' => false,
                'has_contract' => false,
                'criticality' => ProjectCriticality::Low,
                'status' => ProjectStatus::Active,
                'members' => array_filter([$pm->id, $po?->id, $developer?->id, $qa?->id]),
            ],
            [
                'key' => 'WBP',
                'name' => 'Web Billing Portal',
                'objective' => 'Build an internal invoicing and payment reconciliation portal for finance operations.',
                'team_size' => 5,
                'duration_weeks' => 10,
                'has_external_customer' => false,
                'has_contract' => false,
                'criticality' => ProjectCriticality::Medium,
                'status' => ProjectStatus::Draft,
                'members' => array_filter([$pm->id, $po?->id, $developer?->id, $qa?->id]),
            ],
            [
                'key' => 'ERP',
                'name' => 'Enterprise Client ERP',
                'objective' => 'Deliver a contracted ERP integration with strict SLA and audit compliance.',
                'team_size' => 8,
                'duration_weeks' => 20,
                'has_external_customer' => true,
                'has_contract' => true,
                'criticality' => ProjectCriticality::High,
                'status' => ProjectStatus::Active,
                'members' => array_filter([$pm->id, $po?->id]),
            ],
        ];

        foreach ($projects as $definition) {
            $memberIds = $definition['members'];
            unset($definition['members']);

            $suggestedProfile = $suggester->suggest(
                teamSize: $definition['team_size'],
                durationWeeks: $definition['duration_weeks'],
                hasExternalCustomer: $definition['has_external_customer'],
                hasContract: $definition['has_contract'],
                criticality: $definition['criticality'],
            );

            $project = Project::query()->firstOrCreate(
                ['key' => $definition['key']],
                [
                    ...$definition,
                    'suggested_profile' => $suggestedProfile,
                    'profile' => $suggestedProfile,
                    'created_by' => $pm->id,
                    'activated_at' => $definition['status'] === ProjectStatus::Active ? now() : null,
                ],
            );

            $project->members()->syncWithoutDetaching($memberIds);
        }
    }
}
