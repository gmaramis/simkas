@extends('layouts.dashboard')

@section('title', 'Versi & pembaruan - Simkas')
@section('page-title', 'Versi & pembaruan')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <p class="text-sm text-gray-600">
            Anda menjalankan <strong class="text-gray-900">{{ config('simkas.name', 'Simkas') }}</strong>
            versi <span class="font-mono font-semibold text-blue-700">{{ $version }}</span>.
        </p>
        <p class="mt-2 text-xs text-gray-500">
            Nomor versi mengikuti <em>semantic versioning</em> (major.minor.patch). Detail tiap rilis ada di bawah; sumber: <code class="rounded bg-gray-100 px-1 text-xs">CHANGELOG.md</code> di repositori.
        </p>
    </div>

    @if(empty($releases))
        <p class="text-sm text-gray-600">Belum ada entri changelog.</p>
    @else
        <div class="space-y-4">
            @foreach($releases as $rel)
                <article class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                    <h2 class="text-base font-semibold text-gray-900">
                        Versi {{ $rel['version'] }}
                        @if(!empty($rel['date']))
                            <span class="font-normal text-gray-500">· {{ $rel['date'] }}</span>
                        @endif
                    </h2>
                    @if(trim($rel['body']) !== '')
                        <div class="changelog-body prose prose-sm mt-3 max-w-none text-gray-800 prose-headings:text-gray-900 prose-a:text-blue-600">
                            {!! \App\Services\ChangelogService::bodyToHtml($rel['body']) !!}
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
