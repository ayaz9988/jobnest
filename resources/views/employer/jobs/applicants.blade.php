<x-layouts::app :title="'المتقدمون'">
    @php
        $transitionClasses = [
            'amber' => 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300 dark:hover:bg-amber-500/20',
            'blue' => 'border-sky-300 bg-sky-50 text-sky-800 hover:bg-sky-100 dark:border-sky-500/30 dark:bg-sky-500/10 dark:text-sky-300 dark:hover:bg-sky-500/20',
            'green' => 'border-green-300 bg-green-50 text-green-800 hover:bg-green-100 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-300 dark:hover:bg-green-500/20',
            'red' => 'border-red-300 bg-red-50 text-red-800 hover:bg-red-100 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300 dark:hover:bg-red-500/20',
            'zinc' => 'border-neutral-300 bg-white text-neutral-700 hover:bg-neutral-50 dark:border-neutral-700 dark:bg-zinc-900 dark:text-neutral-200 dark:hover:bg-neutral-800',
        ];
    @endphp

    <div class="flex w-full flex-1 flex-col gap-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <a
                    href="{{ route('employer.jobs.index') }}"
                    class="text-sm font-medium text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white"
                >
                    ← رجوع إلى وظائفي
                </a>

                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <h1 class="text-xl font-semibold text-neutral-900 dark:text-white">المتقدمون</h1>

                    <flux:badge :color="\App\Support\JobListingOptions::jobStatusColor($jobListing->status)">
                        {{ \App\Support\JobListingOptions::jobStatus($jobListing->status) }}
                    </flux:badge>
                </div>

                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                    {{ $jobListing->title }}
                    · {{ \App\Support\JobListingOptions::employmentType($jobListing->employment_type) }}
                    · {{ \App\Support\JobListingOptions::workplaceType($jobListing->workplace_type) }}
                </p>
            </div>

            <flux:button :href="route('employer.jobs.edit', $jobListing)" variant="filled" icon="pencil-square">
                تعديل الوظيفة
            </flux:button>
        </div>

        @include('employer.partials.flash')

        <section class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-zinc-900">
            <form method="GET" action="{{ route('employer.jobs.applicants', $jobListing) }}" class="flex flex-wrap items-end justify-between gap-3">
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
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-3">
                    <p class="text-xs text-neutral-500 dark:text-neutral-400">
                        {{ $applications->total() }} متقدم
                    </p>

                    @if ($status !== '')
                        <a
                            href="{{ route('employer.jobs.applicants', $jobListing) }}"
                            class="text-xs font-medium text-violet-700 transition hover:text-violet-900 dark:text-violet-300 dark:hover:text-violet-100"
                        >
                            مسح الفلتر
                        </a>
                    @endif
                </div>
            </form>
        </section>

        <div class="space-y-4">
            @forelse ($applications as $application)
                <article class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-zinc-900">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-violet-100 text-sm font-semibold text-violet-700 dark:bg-violet-500/15 dark:text-violet-300">
                                {{ $application->user?->initials() ?? '؟' }}
                            </span>

                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-neutral-900 dark:text-white">
                                    {{ $application->user?->name ?? 'متقدم غير معروف' }}
                                </p>

                                <p class="mt-0.5 truncate text-xs text-neutral-500 dark:text-neutral-400">
                                    {{ $application->user?->email }}
                                    @if ($application->user?->location)
                                        · {{ $application->user->location }}
                                    @endif
                                    · تقدم في {{ $application->applied_at?->format('Y-m-d') ?? 'غير محدد' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <flux:badge :color="\App\Support\JobListingOptions::applicationStatusColor($application->status)">
                                {{ \App\Support\JobListingOptions::applicationStatus($application->status) }}
                            </flux:badge>

                            @if ($application->resume?->hasStoredFile())
                                <a
                                    href="{{ route('employer.applications.resume', $application) }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-xs font-medium text-neutral-700 shadow-xs transition hover:bg-neutral-50 dark:border-neutral-700 dark:bg-zinc-900 dark:text-neutral-200 dark:hover:bg-neutral-800"
                                >
                                    <flux:icon.document-arrow-down class="size-3.5" />
                                    تحميل السيرة
                                </a>
                            @endif
                        </div>
                    </div>

                    @if (filled($application->cover_letter))
                        <p class="mt-3 line-clamp-3 rounded-lg bg-neutral-50 px-3 py-2 text-sm text-neutral-600 dark:bg-neutral-800/60 dark:text-neutral-300">
                            {{ $application->cover_letter }}
                        </p>
                    @endif

                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-neutral-100 pt-4 dark:border-neutral-800">
                        @forelse ($transitionOptions->get($application->id, []) as $option)
                            <form method="POST" action="{{ route('employer.applications.transition', $application) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="to" value="{{ $option['to'] }}" />

                                <button
                                    type="submit"
                                    class="rounded-lg border px-3 py-1.5 text-xs font-semibold shadow-xs transition {{ $transitionClasses[$option['color']] ?? $transitionClasses['zinc'] }}"
                                >
                                    {{ $option['label'] }}
                                </button>
                            </form>
                        @empty
                            <span class="text-xs text-neutral-500 dark:text-neutral-400">
                                لا توجد إجراءات متاحة لهذا الطلب.
                            </span>
                        @endforelse
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-neutral-300 bg-white p-10 text-center dark:border-neutral-700 dark:bg-zinc-900">
                    <p class="text-sm text-neutral-500 dark:text-neutral-400">
                        {{ $status !== '' ? 'لا يوجد متقدمون بهذه الحالة.' : 'لم يتقدم أحد على هذه الوظيفة بعد.' }}
                    </p>

                    @if ($status !== '')
                        <flux:button :href="route('employer.jobs.applicants', $jobListing)" size="sm" variant="filled" class="mt-4">
                            عرض جميع المتقدمين
                        </flux:button>
                    @endif
                </div>
            @endforelse
        </div>

        @if ($applications->hasPages())
            <div class="flex justify-center">
                {{ $applications->links() }}
            </div>
        @endif
    </div>
</x-layouts::app>
