<x-layouts::app :title="'لوحة التحكم'">
    @php
        $employer = auth()->user();

        $openListings = $employer->jobListings()
            ->open()
            ->withCount('applications')
            ->latest('published_at')
            ->take(4)
            ->get();
    @endphp

    <div class="flex w-full flex-1 flex-col gap-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-xl font-semibold text-neutral-900 dark:text-white">لوحة التحكم</h1>
                <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                    أدر وظائفك وتابع المتقدمين من مكان واحد.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <flux:button :href="route('employer.jobs.index')" variant="filled" icon="briefcase">
                    وظائفي
                </flux:button>
                <flux:button :href="route('employer.jobs.create')" variant="primary" icon="plus">
                    نشر وظيفة
                </flux:button>
            </div>
        </div>

        @include('employer.partials.flash')

        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([
                ['label' => 'وظائف نشطة', 'value' => $stats['active_listings'], 'icon' => 'briefcase'],
                ['label' => 'إجمالي الطلبات', 'value' => $stats['total_applications'], 'icon' => 'users'],
                ['label' => 'طلبات جديدة', 'value' => $stats['new_applications'], 'icon' => 'inbox'],
                ['label' => 'مقابلات', 'value' => $stats['interviews'], 'icon' => 'calendar-days'],
            ] as $stat)
                <div class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-zinc-900">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-2xl font-semibold text-neutral-900 dark:text-white">
                            {{ $stat['value'] }}
                        </span>

                        <flux:icon :name="$stat['icon']" class="size-5 text-neutral-400 dark:text-neutral-500" />
                    </div>

                    <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                        {{ $stat['label'] }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <section class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-zinc-900">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-neutral-900 dark:text-white">أحدث المتقدمين</h2>

                    <flux:button :href="route('employer.jobs.index')" size="sm" variant="ghost" icon="arrow-left">
                        عرض الوظائف
                    </flux:button>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($recentApplications as $application)
                        <a
                            @if ($application->jobListing)
                                href="{{ route('employer.jobs.applicants', $application->jobListing) }}"
                            @endif
                            class="flex items-center justify-between gap-3 rounded-lg border border-neutral-200 p-3 transition hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-800"
                        >
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-violet-100 text-xs font-semibold text-violet-700 dark:bg-violet-500/15 dark:text-violet-300">
                                    {{ $application->user?->initials() ?? '؟' }}
                                </span>

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-neutral-900 dark:text-white">
                                        {{ $application->user?->name ?? 'متقدم غير معروف' }}
                                    </p>

                                    <p class="mt-0.5 truncate text-xs text-neutral-500 dark:text-neutral-400">
                                        {{ $application->jobListing?->title ?? 'وظيفة محذوفة' }}
                                    </p>
                                </div>
                            </div>

                            <flux:badge size="sm" :color="\App\Support\JobListingOptions::applicationStatusColor($application->status)">
                                {{ \App\Support\JobListingOptions::applicationStatus($application->status) }}
                            </flux:badge>
                        </a>
                    @empty
                        <div class="rounded-lg border border-dashed border-neutral-300 p-6 text-center dark:border-neutral-700">
                            <p class="text-sm text-neutral-500 dark:text-neutral-400">
                                لم يتقدم أحد على وظائفك بعد.
                            </p>

                            <flux:button :href="route('employer.jobs.create')" size="sm" variant="primary" class="mt-3" icon="plus">
                                نشر وظيفة
                            </flux:button>
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-zinc-900">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-neutral-900 dark:text-white">وظائفك المفتوحة</h2>

                    <flux:button :href="route('employer.jobs.index')" size="sm" variant="ghost" icon="arrow-left">
                        عرض الكل
                    </flux:button>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($openListings as $listing)
                        <div class="flex items-center justify-between gap-3 rounded-lg border border-neutral-200 p-3 dark:border-neutral-700">
                            <div class="min-w-0">
                                <a
                                    href="{{ route('employer.jobs.edit', $listing) }}"
                                    class="block truncate text-sm font-medium text-neutral-900 transition hover:text-violet-700 dark:text-white dark:hover:text-violet-300"
                                >
                                    {{ $listing->title }}
                                </a>

                                <p class="mt-0.5 text-xs text-neutral-500 dark:text-neutral-400">
                                    {{ $listing->applications_count }} متقدم
                                </p>
                            </div>

                            <flux:button :href="route('employer.jobs.applicants', $listing)" size="sm" variant="filled" icon="users">
                                المتقدمون
                            </flux:button>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-neutral-300 p-6 text-center dark:border-neutral-700">
                            <p class="text-sm text-neutral-500 dark:text-neutral-400">
                                لا توجد وظائف مفتوحة حالياً.
                            </p>

                            <flux:button :href="route('employer.jobs.create')" size="sm" variant="primary" class="mt-3" icon="plus">
                                انشر وظيفتك الأولى
                            </flux:button>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-layouts::app>
