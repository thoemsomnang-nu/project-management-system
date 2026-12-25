@php
    $isEdit = isset($project);
    $selectedMembers = collect(old('member_ids', $isEdit ? $project->members->pluck('id')->all() : [auth()->id()]))
        ->map(fn ($id) => (int) $id)
        ->all();
    $selectedCriticality = old('criticality', $isEdit ? $project->criticality->value : 'medium');
    $selectedProfile = old('profile', $isEdit ? $project->profile->value : '');
    $hasExternalCustomer = (bool) old('has_external_customer', $isEdit ? $project->has_external_customer : false);
    $hasContract = (bool) old('has_contract', $isEdit ? $project->has_contract : false);
@endphp

<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-900">Project details</h2>

            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="key" class="block text-sm font-medium text-slate-700">Project key</label>
                    <input
                        id="key"
                        name="key"
                        type="text"
                        value="{{ old('key', $isEdit ? $project->key : '') }}"
                        placeholder="TMP"
                        maxlength="10"
                        required
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm uppercase shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                    @error('key')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $isEdit ? $project->name : '') }}"
                        placeholder="Team Mobile Prototype"
                        required
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <label for="objective" class="block text-sm font-medium text-slate-700">Objective</label>
                <textarea
                    id="objective"
                    name="objective"
                    rows="3"
                    required
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >{{ old('objective', $isEdit ? $project->objective : '') }}</textarea>
                @error('objective')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-900">Profile criteria</h2>
            <p class="mt-1 text-sm text-slate-500">These factors automatically suggest Lite, Standard, or Formal.</p>

            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="team_size" class="block text-sm font-medium text-slate-700">Team size</label>
                    <input
                        id="team_size"
                        name="team_size"
                        type="number"
                        min="1"
                        max="500"
                        value="{{ old('team_size', $isEdit ? $project->team_size : 4) }}"
                        required
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                    @error('team_size')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="duration_weeks" class="block text-sm font-medium text-slate-700">Duration (weeks)</label>
                    <input
                        id="duration_weeks"
                        name="duration_weeks"
                        type="number"
                        min="1"
                        max="520"
                        value="{{ old('duration_weeks', $isEdit ? $project->duration_weeks : 8) }}"
                        required
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                    @error('duration_weeks')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="criticality" class="block text-sm font-medium text-slate-700">Criticality</label>
                    <select
                        id="criticality"
                        name="criticality"
                        required
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                        @foreach ($criticalities as $criticality)
                            <option value="{{ $criticality->value }}" @selected($selectedCriticality === $criticality->value)>
                                {{ $criticality->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('criticality')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <fieldset class="rounded-lg border border-slate-200 p-3">
                    <legend class="px-1 text-xs font-medium text-slate-600">External customer?</legend>
                    <div class="mt-1 flex items-center gap-6 text-sm">
                        <label class="flex items-center gap-2">
                            <input type="radio" name="has_external_customer" value="1" @checked($hasExternalCustomer) class="text-indigo-600 focus:ring-indigo-500">
                            Yes
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="radio" name="has_external_customer" value="0" @checked(! $hasExternalCustomer) class="text-indigo-600 focus:ring-indigo-500">
                            No
                        </label>
                    </div>
                </fieldset>

                <fieldset class="rounded-lg border border-slate-200 p-3">
                    <legend class="px-1 text-xs font-medium text-slate-600">Contract?</legend>
                    <div class="mt-1 flex items-center gap-6 text-sm">
                        <label class="flex items-center gap-2">
                            <input type="radio" name="has_contract" value="1" @checked($hasContract) class="text-indigo-600 focus:ring-indigo-500">
                            Yes
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="radio" name="has_contract" value="0" @checked(! $hasContract) class="text-indigo-600 focus:ring-indigo-500">
                            No
                        </label>
                    </div>
                </fieldset>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-900">Team members</h2>
            <p class="mt-1 text-sm text-slate-500">Developers and QA only see projects they belong to.</p>

            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach ($users as $member)
                    <label class="flex cursor-pointer items-center justify-between rounded-lg border border-slate-200 px-3 py-2.5 text-sm transition hover:bg-slate-50">
                        <span class="flex items-center gap-2.5">
                            <input
                                type="checkbox"
                                name="member_ids[]"
                                value="{{ $member->id }}"
                                @checked(in_array($member->id, $selectedMembers, true))
                                class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                            >
                            <span class="font-medium text-slate-900">{{ $member->name }}</span>
                        </span>
                        <span class="text-xs text-slate-500">{{ $member->role->label() }}</span>
                    </label>
                @endforeach
            </div>
            @error('member_ids')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="space-y-6">
        <div class="sticky top-6 rounded-xl border border-indigo-200 bg-indigo-50/60 p-6 shadow-sm">
            <div class="text-xs font-semibold uppercase tracking-wide text-indigo-700">Suggested profile</div>
            <div id="suggested-profile-label" class="mt-1 text-2xl font-semibold text-slate-900">Standard</div>
            <p id="suggested-profile-reason" class="mt-1.5 text-xs leading-relaxed text-slate-600">
                Calculating suggestion from your inputs…
            </p>

            <div class="mt-5 border-t border-indigo-200/80 pt-4">
                <div class="mb-2.5 text-xs font-semibold uppercase tracking-wide text-slate-700">Accept or override profile</div>
                <div class="space-y-2.5">
                    @foreach ($profiles as $profile)
                        <label class="block cursor-pointer rounded-lg border border-slate-200 bg-white p-3 transition hover:border-indigo-300">
                            <div class="flex items-start gap-2.5">
                                <input
                                    type="radio"
                                    name="profile"
                                    value="{{ $profile->value }}"
                                    data-profile-radio="{{ $profile->value }}"
                                    @checked($selectedProfile === $profile->value)
                                    class="mt-0.5 text-indigo-600 focus:ring-indigo-500"
                                >
                                <div>
                                    <div class="flex items-center gap-2 text-sm font-medium text-slate-900">
                                        <span>{{ $profile->label() }}</span>
                                        <span
                                            data-suggested-badge="{{ $profile->value }}"
                                            class="hidden rounded-full bg-indigo-100 px-2 py-0.5 text-[10px] font-semibold uppercase text-indigo-700"
                                        >
                                            Suggested
                                        </span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $profile->description() }}</p>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('profile')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <a
                    href="{{ $isEdit ? route('projects.show', $project) : route('projects.index') }}"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Cancel
                </a>
                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500"
                >
                    {{ $isEdit ? 'Save changes' : 'Create as Draft' }}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const teamSizeInput = document.getElementById('team_size');
        const durationInput = document.getElementById('duration_weeks');
        const criticalityInput = document.getElementById('criticality');
        const labelEl = document.getElementById('suggested-profile-label');
        const reasonEl = document.getElementById('suggested-profile-reason');
        const hasInitialProfile = @json($selectedProfile !== '');
        let userOverrodeProfile = hasInitialProfile;

        const labels = { lite: 'Lite', standard: 'Standard', formal: 'Formal' };

        document.querySelectorAll('[data-profile-radio]').forEach((radio) => {
            radio.addEventListener('change', () => {
                userOverrodeProfile = true;
            });
        });

        function updateSuggestion() {
            const teamSize = parseInt(teamSizeInput.value || '0', 10);
            const durationWeeks = parseInt(durationInput.value || '0', 10);
            const criticality = criticalityInput.value;
            const hasExternalCustomer = document.querySelector('input[name="has_external_customer"]:checked')?.value === '1';
            const hasContract = document.querySelector('input[name="has_contract"]:checked')?.value === '1';

            let suggested = 'standard';
            let reason = 'Suggested Standard because it exceeds Lite limits without Formal triggers.';
            const formalReasons = [];

            if (hasExternalCustomer) formalReasons.push('external customer');
            if (hasContract) formalReasons.push('contract');
            if (criticality === 'high') formalReasons.push('high criticality');

            if (formalReasons.length > 0) {
                suggested = 'formal';
                reason = 'Suggested Formal because the project involves: ' + formalReasons.join(', ') + '.';
            } else if (teamSize > 0 && teamSize <= 3 && durationWeeks > 0 && durationWeeks <= 6) {
                suggested = 'lite';
                reason = 'Suggested Lite because team size is 3 or fewer and duration is 6 weeks or less.';
            }

            labelEl.textContent = labels[suggested];
            reasonEl.textContent = reason;

            document.querySelectorAll('[data-suggested-badge]').forEach((badge) => {
                badge.classList.toggle('hidden', badge.dataset.suggestedBadge !== suggested);
            });

            if (!userOverrodeProfile) {
                const targetRadio = document.querySelector('[data-profile-radio="' + suggested + '"]');
                if (targetRadio) targetRadio.checked = true;
            }
        }

        [teamSizeInput, durationInput, criticalityInput].forEach((el) => {
            el?.addEventListener('input', updateSuggestion);
            el?.addEventListener('change', updateSuggestion);
        });

        document.querySelectorAll('input[name="has_external_customer"], input[name="has_contract"]').forEach((el) => {
            el.addEventListener('change', updateSuggestion);
        });

        updateSuggestion();
    })();
</script>
