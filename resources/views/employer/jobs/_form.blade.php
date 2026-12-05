@php
    $jobListing = $jobListing ?? null;
    $selectedSkills = $selectedSkills ?? [];
    $requiredSkills = $requiredSkills ?? [];
    $publishable = $publishable ?? true;
    $submitLabel = $submitLabel ?? 'حفظ التغييرات';

    $selected = array_map('strval', (array) old('selected_skills', $selectedSkills));
    $required = array_map('strval', (array) old('required_skills', $requiredSkills));

    $fieldClass = 'w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 shadow-xs transition placeholder:text-neutral-400 focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/30 dark:border-neutral-700 dark:bg-zinc-950 dark:text-white dark:placeholder:text-neutral-500';
    $labelClass = 'text-sm font-medium text-neutral-800 dark:text-neutral-200';
    $errorClass = 'border-red-400 focus:border-red-500 focus:ring-red-500/30 dark:border-red-500';
@endphp

<form method="POST" action="{{ $action }}" class="flex flex-col gap-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <section class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-zinc-900">
        <h2 class="text-base font-semibold text-neutral-900 dark:text-white">التفاصيل الأساسية</h2>
        <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
            المعلومات التي ستظهر للباحثين عن عمل.
        </p>

        <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="title" class="{{ $labelClass }}">
                    عنوان الوظيفة <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $jobListing?->title) }}"
                    class="{{ $fieldClass }} @error('title') {{ $errorClass }} @enderror"
                    placeholder="مثال: مطوّر Laravel أول"
                    required
                />
                @error('title')
                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="category_id" class="{{ $labelClass }}">
                    التصنيف <span class="text-red-500">*</span>
                </label>
                <select
                    id="category_id"
                    name="category_id"
                    class="{{ $fieldClass }} @error('category_id') {{ $errorClass }} @enderror"
                    required
                >
                    <option value="">اختر التصنيف</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $jobListing?->category_id ?? '') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="location" class="{{ $labelClass }}">الموقع</label>
                <input
                    type="text"
                    id="location"
                    name="location"
                    value="{{ old('location', $jobListing?->location) }}"
                    class="{{ $fieldClass }} @error('location') {{ $errorClass }} @enderror"
                    placeholder="مثال: دبي، الإمارات"
                />
                @error('location')
                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="employment_type" class="{{ $labelClass }}">
                    نوع التوظيف <span class="text-red-500">*</span>
                </label>
                <select
                    id="employment_type"
                    name="employment_type"
                    class="{{ $fieldClass }} @error('employment_type') {{ $errorClass }} @enderror"
                    required
                >
                    <option value="">اختر نوع التوظيف</option>
                    @foreach (\App\Support\JobListingOptions::employmentTypes() as $value => $label)
                        <option value="{{ $value }}" @selected(old('employment_type', $jobListing?->employment_type) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('employment_type')
                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="workplace_type" class="{{ $labelClass }}">
                    مكان العمل <span class="text-red-500">*</span>
                </label>
                <select
                    id="workplace_type"
                    name="workplace_type"
                    class="{{ $fieldClass }} @error('workplace_type') {{ $errorClass }} @enderror"
                    required
                >
                    <option value="">اختر مكان العمل</option>
                    @foreach (\App\Support\JobListingOptions::workplaceTypes() as $value => $label)
                        <option value="{{ $value }}" @selected(old('workplace_type', $jobListing?->workplace_type) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('workplace_type')
                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5 md:col-span-2">
                <span class="{{ $labelClass }}">الراتب</span>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="flex flex-col gap-1.5">
                        <input
                            type="number"
                            name="salary_min"
                            value="{{ old('salary_min', $jobListing?->salary_min) }}"
                            min="0"
                            dir="ltr"
                            class="{{ $fieldClass }} @error('salary_min') {{ $errorClass }} @enderror"
                            placeholder="الحد الأدنى"
                            aria-label="الحد الأدنى للراتب"
                        />
                        @error('salary_min')
                            <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <input
                            type="number"
                            name="salary_max"
                            value="{{ old('salary_max', $jobListing?->salary_max) }}"
                            min="0"
                            dir="ltr"
                            class="{{ $fieldClass }} @error('salary_max') {{ $errorClass }} @enderror"
                            placeholder="الحد الأعلى"
                            aria-label="الحد الأعلى للراتب"
                        />
                        @error('salary_max')
                            <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <select
                            name="salary_currency"
                            dir="ltr"
                            class="{{ $fieldClass }} @error('salary_currency') {{ $errorClass }} @enderror"
                            aria-label="العملة"
                        >
                            <option value="">العملة</option>
                            @foreach (['USD', 'AED', 'SAR', 'QAR', 'JOD', 'EGP', 'KWD', 'BHD', 'OMR'] as $currency)
                                <option value="{{ $currency }}" @selected(old('salary_currency', $jobListing?->salary_currency) === $currency)>
                                    {{ $currency }}
                                </option>
                            @endforeach
                        </select>
                        @error('salary_currency')
                            <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="expires_at" class="{{ $labelClass }}">تاريخ انتهاء الوظيفة</label>
                <input
                    type="date"
                    id="expires_at"
                    name="expires_at"
                    value="{{ old('expires_at', $jobListing?->expires_at?->format('Y-m-d')) }}"
                    dir="ltr"
                    class="{{ $fieldClass }} @error('expires_at') {{ $errorClass }} @enderror"
                />
                <p class="text-xs text-neutral-500 dark:text-neutral-400">
                    مطلوب أن يكون في المستقبل عند النشر.
                </p>
                @error('expires_at')
                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5 md:col-span-2">
                <label for="description" class="{{ $labelClass }}">
                    وصف الوظيفة <span class="text-red-500">*</span>
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="6"
                    class="{{ $fieldClass }} @error('description') {{ $errorClass }} @enderror"
                    placeholder="اكتب المهام والمتطلبات والمزايا..."
                    required
                >{{ old('description', $jobListing?->description) }}</textarea>
                @error('description')
                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-zinc-900">
        <h2 class="text-base font-semibold text-neutral-900 dark:text-white">المهارات</h2>
        <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
            اختر المهارات المرتبطة بالوظيفة، وحدد المهارات المطلوبة منها.
        </p>

        <div id="job-skills" class="mt-5 grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($skills as $skill)
                @php($skillId = (string) $skill->id)
                <div class="flex items-center justify-between gap-3 rounded-lg border border-neutral-200 px-3 py-2 dark:border-neutral-700">
                    <label class="flex items-center gap-2 text-sm text-neutral-800 dark:text-neutral-200">
                        <input
                            type="checkbox"
                            name="selected_skills[]"
                            value="{{ $skill->id }}"
                            class="size-4 rounded border-neutral-300 accent-violet-600"
                            data-selects-skill="{{ $skill->id }}"
                            @checked(in_array($skillId, $selected, true))
                        />
                        {{ $skill->name }}
                    </label>

                    <label class="flex items-center gap-1.5 text-xs text-neutral-500 dark:text-neutral-400">
                        <input
                            type="checkbox"
                            name="required_skills[]"
                            value="{{ $skill->id }}"
                            class="size-3.5 rounded border-neutral-300 accent-amber-500"
                            data-requires-skill="{{ $skill->id }}"
                            @checked(in_array($skillId, $required, true))
                        />
                        مطلوبة
                    </label>
                </div>
            @endforeach
        </div>

        @foreach (collect($errors->get('selected_skills'))->flatten()->merge(collect($errors->get('selected_skills.*'))->flatten()) as $message)
            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @endforeach

        @foreach (collect($errors->get('required_skills'))->flatten()->merge(collect($errors->get('required_skills.*'))->flatten()) as $message)
            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @endforeach
    </section>

    @error('publish')
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
            {{ $message }}
        </div>
    @enderror

    <div class="flex flex-wrap items-center justify-between gap-3">
        <a
            href="{{ route('employer.jobs.index') }}"
            class="text-sm font-medium text-neutral-600 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white"
        >
            رجوع إلى وظائفي
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <button
                type="submit"
                name="intent"
                value="save"
                class="inline-flex items-center gap-2 rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm font-semibold text-neutral-700 shadow-xs transition hover:bg-neutral-50 dark:border-neutral-700 dark:bg-zinc-900 dark:text-neutral-200 dark:hover:bg-neutral-800"
            >
                {{ $submitLabel }}
            </button>

            @if ($publishable)
                <button
                    type="submit"
                    name="intent"
                    value="publish"
                    class="inline-flex items-center gap-2 rounded-lg bg-violet-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-violet-700 focus:outline-none focus:ring-2 focus:ring-violet-500/40"
                >
                    نشر الوظيفة
                </button>
            @endif
        </div>
    </div>
</form>

<script>
    (() => {
        const root = document.getElementById('job-skills');

        if (!root) {
            return;
        }

        const sync = () => {
            root.querySelectorAll('[data-selects-skill]').forEach((option) => {
                const requiredBox = root.querySelector(`[data-requires-skill="${option.dataset.selectsSkill}"]`);

                if (!requiredBox) {
                    return;
                }

                requiredBox.disabled = !option.checked;

                if (!option.checked) {
                    requiredBox.checked = false;
                }
            });
        };

        root.addEventListener('change', sync);
        sync();
    })();
</script>
