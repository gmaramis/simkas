@props([
    'code',
    'grammar',
    'lightTheme' => 'light-plus',
    'darkTheme' => 'dark-plus',
    'withGutter' => false,
    'startingLine' => 1,
    'highlightedLine' => null,
    'truncate' => false,
])

@use('Phiki\Phiki')
@use('Phiki\Grammar\Grammar')
@use('Phiki\Theme\Theme')
@use('Phiki\Transformers\Decorations\GutterDecoration')
@use('Phiki\Transformers\Decorations\LineDecoration')
@use('Phiki\Transformers\Decorations\PreDecoration')

@if (config('app.debug_exception_syntax_phiki'))
@php
    $highlightedCode = (new Phiki)->codeToHtml($code, $grammar, ['light' => $lightTheme, 'dark' => $darkTheme])
        ->withGutter($withGutter)
        ->startingLine($startingLine)
        ->decoration(
            PreDecoration::make()->class('bg-transparent!', $truncate ? ' truncate' : ''),
            GutterDecoration::make()->class('mr-6 text-neutral-500! dark:text-neutral-600!'),
        );

    if ($highlightedLine !== null) {
        $highlightedCode->decoration(
            LineDecoration::forLine($highlightedLine)->class('bg-rose-200! [&_.line-number]:dark:text-white! dark:bg-rose-900!'),
        );
    }
@endphp

<div {{ $attributes }}>
    {!! $highlightedCode !!}
</div>
@else
@php
    $normalized = str_replace(["\r\n", "\r"], "\n", (string) $code);
    $lines = $normalized === '' ? [] : explode("\n", $normalized);
    $lineStart = max(1, (int) $startingLine);
@endphp

<div {{ $attributes }}>
    <pre class="m-0 overflow-x-auto bg-transparent p-0 text-sm leading-relaxed {{ $truncate ? 'truncate' : '' }}">
@foreach ($lines as $i => $line)
@php
    $lineNo = $lineStart + $i;
    $isHl = $highlightedLine !== null && (int) $highlightedLine === (int) $i;
    $lineClass = 'line block px-4 py-1 even:bg-white odd:bg-white/2 even:dark:bg-white/2 odd:dark:bg-white/4';
    if ($isHl) {
        $lineClass .= ' bg-rose-200 dark:bg-rose-900';
    }
@endphp
<span class="{{ $lineClass }}">@if ($withGutter)<span class="mr-6 inline-block min-w-[2.5rem] select-none text-right text-neutral-500 dark:text-neutral-600">{{ $lineNo }}</span>@endif<span class="whitespace-pre font-mono text-neutral-800 dark:text-neutral-200">{{ e($line) }}</span></span>
@endforeach
    </pre>
</div>
@endif
