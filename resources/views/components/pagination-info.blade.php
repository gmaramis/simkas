@props(['paginator'])

@if($paginator->total() > 0)
    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="text-sm text-gray-700">
            Menampilkan {{ $paginator->firstItem() ?? 0 }} sampai {{ $paginator->lastItem() ?? 0 }}
            dari {{ $paginator->total() }} data
        </div>
        @if($paginator->hasPages())
            <div class="flex flex-wrap items-center gap-2">
                {{ $paginator->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
@endif

