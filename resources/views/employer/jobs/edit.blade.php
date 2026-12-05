<x-layouts::app :title="'تعديل الوظيفة'">
    @php
        $statusColor = \App\Support\JobListingOptions::jobStatusColor($jobListing->status);
        $publishable = in_array($jobListing->status, [\App\Models\JobListing::STATUS_DRAFT, \App\Models\JobListing::STATUS_CLOSED], true);
        $isOpen = $jobListing->status === \App\Models\JobListing::STATUS_OPEN;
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
                    <h1 class="text-xl font-semibold text-neutral-900 dark:text-white">
                        {{ $jobListing->title }}
                    </h1>

                    <flux:badge :color="$statusColor">
                        {{ \App\Support\JobListingOptions::jobStatus($jobListing->status) }}
                    </flux:badge>
                </div>

                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                    {{ \App\Support\JobListingOptions::employmentType($jobListing->employment_type) }}
                    · {{ \App\Support\JobListingOptions::workplaceType($jobListing->workplace_type) }}
                    @if ($jobListing->location)
                        · {{ $jobListing->location }}
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <flux:button :href="route('employer.jobs.applicants', $jobListing)" variant="filled" icon="users">
                    المتقدمون
                </flux:button>

                @if ($jobListing->isOpen())
                    <flux:link :href="route('jobs.show', $jobListing)" target="_blank" class="text-sm">
                        عرض الصفحة العامة
                    </flux:link>
                @endif
            </div>
        </div>

        @include('employer.partials.flash', ['showErrors' => false])

        @error('status')
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                {{ $message }}
            </div>
        @enderror

        @if ($isOpen)
            <section class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-zinc-900">
                <h2 class="text-base font-semibold text-neutral-900 dark:text-white">حالة الوظيفة</h2>
                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                    الوظيفة منشورة حالياً. يمكنك إغلاقها لإيقاف استقبال الطلبات، أو تعيينها كمكتملة عند شغلها.
                </p>

                <div class="mt-4 flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('employer.jobs.close', $jobListing) }}">
                        @csrf
                        @method('PATCH')
                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm font-semibold text-neutral-700 shadow-xs transition hover:bg-neutral-50 dark:border-neutral-700 dark:bg-zinc-900 dark:text-neutral-200 dark:hover:bg-neutral-800"
                        >
                            إغلاق الوظيفة
                        </button>
                    </form>

                    <form method="POST" action="{{ route('employer.jobs.fill', $jobListing) }}">
                        @csrf
                        @method('PATCH')
                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-lg border border-green-300 bg-green-50 px-3 py-2 text-sm font-semibold text-green-800 shadow-xs transition hover:bg-green-100 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-300 dark:hover:bg-green-500/20"
                        >
                            تعيين كمكتملة
                        </button>
                    </form>
                </div>
            </section>
        @endif

        @if ($jobListing->published_at || $jobListing->expires_at)
            <section class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-zinc-900">
                <div class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                    @if ($jobListing->published_at)
                        <p class="text-neutral-500 dark:text-neutral-400">
                            تاريخ النشر:
                            <span class="font-medium text-neutral-900 dark:text-white">{{ $jobListing->published_at->format('Y-m-d') }}</span>
                        </p>
                    @endif

                    @if ($jobListing->expires_at)
                        <p class="text-neutral-500 dark:text-neutral-400">
                            تاريخ الانتهاء:
                            <span class="font-medium text-neutral-900 dark:text-white">{{ $jobListing->expires_at->format('Y-m-d') }}</span>
                        </p>
                    @endif
                </div>
            </section>
        @endif

        @include('employer.jobs._form', [
            'action' => route('employer.jobs.update', $jobListing),
            'method' => 'PUT',
            'jobListing' => $jobListing,
            'selectedSkills' => $selectedSkills,
            'requiredSkills' => $requiredSkills,
            'submitLabel' => 'حفظ التغييرات',
            'publishable' => $publishable,
        ])
    </div>
</x-layouts::app>
