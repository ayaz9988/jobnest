<x-layouts::app :title="'وظائفي'">
    <div class="flex w-full flex-1 flex-col gap-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-xl font-semibold text-neutral-900 dark:text-white">وظائفي</h1>
                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                    أدر وظائفك المنشورة والمسودات وتابع عدد المتقدمين.
                </p>
            </div>

            <flux:button :href="route('employer.jobs.create')" variant="primary" icon="plus">
                نشر وظيفة
            </flux:button>
        </div>

        @include('employer.partials.flash')

        <section class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-zinc-900">
            <form method="GET" action="{{ route('employer.jobs.index') }}" class="flex flex-wrap items-end justify-between gap-3">
                <div class="flex flex-col gap-1.5">
                    <label for="status" class="text-sm font-medium text-neutral-800 dark:text-neutral-200">
                        الحالة
                    </label>

                    <select
                        id="status"
                        name="status"
                        onchange="this.form.submit()"
                        class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 shadow-xs transition focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-500/30 dark:border-neutral-700 dark:bg-zinc-950 dark:text-white sm:w-56"
                    >
                        <option value="">جميع الحالات</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-3">
                    <p class="text-xs text-neutral-500 dark:text-neutral-400">
                        {{ $listings->total() }} وظيفة
                    </p>

                    @if ($status !== '')
                        <a
                            href="{{ route('employer.jobs.index') }}"
                            class="text-xs font-medium text-violet-700 transition hover:text-violet-900 dark:text-violet-300 dark:hover:text-violet-100"
                        >
                            مسح الفلتر
                        </a>
                    @endif
                </div>
            </form>
        </section>

        <div class="space-y-4">
            @forelse ($listings as $listing)
                <article class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-zinc-900">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <a
                                    href="{{ route('employer.jobs.edit', $listing) }}"
                                    class="text-lg font-semibold text-neutral-900 transition hover:text-violet-700 dark:text-white dark:hover:text-violet-300"
                                >
                                    {{ $listing->title }}
                                </a>

                                <flux:badge size="sm" :color="\App\Support\JobListingOptions::jobStatusColor($listing->status)">
                                    {{ \App\Support\JobListingOptions::jobStatus($listing->status) }}
                                </flux:badge>

                                @if ($listing->new_applications_count > 0)
                                    <flux:badge size="sm" color="violet">
                                        {{ $listing->new_applications_count }} جديد
                                    </flux:badge>
                                @endif
                            </div>

                            <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                                {{ $listing->category?->name ?? 'بدون تصنيف' }}
                                · {{ \App\Support\JobListingOptions::employmentType($listing->employment_type) }}
                                · {{ \App\Support\JobListingOptions::workplaceType($listing->workplace_type) }}
                                @if ($listing->location)
                                    · {{ $listing->location }}
                                @endif
                            </p>

                            @if ($listing->salary_min || $listing->salary_max)
                                <p class="mt-1 text-sm font-medium text-neutral-700 dark:text-neutral-300">
                                    <span dir="ltr">
                                        {{ $listing->salary_min ? number_format($listing->salary_min) : '—' }}
                                        -
                                        {{ $listing->salary_max ? number_format($listing->salary_max) : '—' }}
                                        {{ $listing->salary_currency }}
                                    </span>
                                </p>
                            @endif
                        </div>

                        <p class="text-xs text-neutral-500 dark:text-neutral-400">
                            أُنشئت {{ $listing->created_at?->format('Y-m-d') }}
                        </p>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-neutral-100 pt-4 dark:border-neutral-800">
                        <div class="flex flex-wrap items-center gap-3 text-xs text-neutral-500 dark:text-neutral-400">
                            <span>{{ $listing->applications_count }} متقدم</span>

                            @if ($listing->new_applications_count > 0)
                                <span class="font-medium text-violet-700 dark:text-violet-300">
                                    {{ $listing->new_applications_count }} بانتظار المراجعة
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <flux:button :href="route('employer.jobs.applicants', $listing)" size="sm" variant="filled" icon="users">
                                المتقدمون
                            </flux:button>
                            <flux:button :href="route('employer.jobs.edit', $listing)" size="sm" variant="primary" icon="pencil-square">
                                تعديل
                            </flux:button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-neutral-300 bg-white p-10 text-center dark:border-neutral-700 dark:bg-zinc-900">
                    <p class="text-sm text-neutral-500 dark:text-neutral-400">
                        {{ $status !== '' ? 'لا توجد وظائف بهذه الحالة.' : 'لم تنشر أي وظيفة بعد.' }}
                    </p>

                    <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                        @if ($status !== '')
                            <flux:button :href="route('employer.jobs.index')" size="sm" variant="filled">
                                عرض جميع الوظائف
                            </flux:button>
                        @endif

                        <flux:button :href="route('employer.jobs.create')" size="sm" variant="primary" icon="plus">
                            نشر وظيفة
                        </flux:button>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($listings->hasPages())
            <div class="flex justify-center">
                {{ $listings->links() }}
            </div>
        @endif
    </div>
</x-layouts::app>
