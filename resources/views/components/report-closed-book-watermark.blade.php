{{-- Watermark halaman web: periode laporan menyentuh bulan tutup buku --}}
<div {{ $attributes->merge(['class' => 'pointer-events-none absolute inset-0 z-[15] overflow-hidden']) }} aria-hidden="true">
    <div class="flex min-h-[320px] w-full items-center justify-center pt-16 md:min-h-[420px]">
        <span class="-rotate-[32deg] select-none text-5xl font-extrabold uppercase tracking-[0.28em] text-red-600/[0.14] sm:text-6xl md:text-7xl">
            Tutup buku
        </span>
    </div>
</div>
