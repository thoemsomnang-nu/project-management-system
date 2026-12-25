<?php

use App\Enums\ProjectCriticality;
use App\Enums\ProjectProfile;
use App\Services\ProjectProfileSuggester;

test('suggests formal when external customer is true', function () {
    $suggester = new ProjectProfileSuggester;

    $profile = $suggester->suggest(
        teamSize: 2,
        durationWeeks: 4,
        hasExternalCustomer: true,
        hasContract: false,
        criticality: ProjectCriticality::Low,
    );

    expect($profile)->toBe(ProjectProfile::Formal);
    expect($suggester->explain(2, 4, true, false, ProjectCriticality::Low))
        ->toContain('external customer');
});

test('suggests formal when contract is true', function () {
    $suggester = new ProjectProfileSuggester;

    $profile = $suggester->suggest(
        teamSize: 2,
        durationWeeks: 4,
        hasExternalCustomer: false,
        hasContract: true,
        criticality: ProjectCriticality::Low,
    );

    expect($profile)->toBe(ProjectProfile::Formal);
    expect($suggester->explain(2, 4, false, true, ProjectCriticality::Low))
        ->toContain('contract');
});

test('suggests formal when criticality is high', function () {
    $suggester = new ProjectProfileSuggester;

    $profile = $suggester->suggest(
        teamSize: 2,
        durationWeeks: 4,
        hasExternalCustomer: false,
        hasContract: false,
        criticality: ProjectCriticality::High,
    );

    expect($profile)->toBe(ProjectProfile::Formal);
    expect($suggester->explain(2, 4, false, false, ProjectCriticality::High))
        ->toContain('high criticality');
});

test('suggests lite when team size is at most 3 and duration is at most 6 weeks without formal triggers', function () {
    $suggester = new ProjectProfileSuggester;

    expect($suggester->suggest(3, 6, false, false, ProjectCriticality::Medium))
        ->toBe(ProjectProfile::Lite)
        ->and($suggester->suggest(1, 2, false, false, ProjectCriticality::Low))
        ->toBe(ProjectProfile::Lite);

    expect($suggester->explain(3, 6, false, false, ProjectCriticality::Low))
        ->toContain('Suggested Lite');
});

test('suggests standard when team size or duration exceeds lite limits without formal triggers', function () {
    $suggester = new ProjectProfileSuggester;

    expect($suggester->suggest(4, 6, false, false, ProjectCriticality::Low))
        ->toBe(ProjectProfile::Standard)
        ->and($suggester->suggest(3, 7, false, false, ProjectCriticality::Low))
        ->toBe(ProjectProfile::Standard)
        ->and($suggester->suggest(5, 12, false, false, ProjectCriticality::Medium))
        ->toBe(ProjectProfile::Standard);

    expect($suggester->explain(4, 6, false, false, ProjectCriticality::Low))
        ->toContain('Suggested Standard');
});
