<x-layouts::app :title="'نشر وظيفة'">
    <div class="flex w-full flex-1 flex-col gap-6">
        <div>
            <h1 class="text-xl font-semibold text-neutral-900 dark:text-white">نشر وظيفة</h1>
            <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
                أضف تفاصيل الوظيفة، ثم احفظها كمسودة أو انشرها مباشرة.
            </p>
        </div>

        @include('employer.partials.flash', ['showErrors' => false])

        @include('employer.jobs._form', [
            'action' => route('employer.jobs.store'),
            'method' => 'POST',
            'jobListing' => null,
            'selectedSkills' => [],
            'requiredSkills' => [],
            'submitLabel' => 'حفظ كمسودة',
            'publishable' => true,
        ])
    </div>
</x-layouts::app>
