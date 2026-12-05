@props(['showErrors' => true])

@php
    $flashStatus = session('status');
    $flashErrors = $showErrors && $errors->any() ? $errors->all() : [];
@endphp

@if (filled($flashStatus))
    <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-300">
        {{ $flashStatus }}
    </div>
@endif

@if ($flashErrors !== [])
    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
        <ul class="list-inside list-disc space-y-1">
            @foreach ($flashErrors as $flashError)
                <li>{{ $flashError }}</li>
            @endforeach
        </ul>
    </div>
@endif
