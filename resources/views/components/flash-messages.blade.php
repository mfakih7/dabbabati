@php
    $success = session('success');
    $error = session('error');
@endphp

@if ($success || $error)
    <div class="space-y-3">
        @if ($success)
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900 shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 shrink-0">
                        <svg viewBox="0 0 20 20" class="h-5 w-5 text-emerald-600" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.707a1 1 0 00-1.414-1.414L9 10.172 7.707 8.879a1 1 0 10-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="text-sm leading-relaxed">{{ $success }}</div>
                </div>
            </div>
        @endif

        @if ($error)
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900 shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 shrink-0">
                        <svg viewBox="0 0 20 20" class="h-5 w-5 text-rose-600" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-5a1 1 0 112 0 1 1 0 01-2 0zm0-8a1 1 0 012 0v6a1 1 0 11-2 0V5z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="text-sm leading-relaxed">{{ $error }}</div>
                </div>
            </div>
        @endif
    </div>
@endif

