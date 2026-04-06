<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;

class SimkasBumpVersionCommand extends Command
{
    protected $signature = 'simkas:bump
                            {level : major, minor, atau patch}
                            {--notes=* : Satu atau lebih poin catatan rilis (opsional)}';

    protected $description = 'Naikkan versi Simkas (semver), perbarui config/simkas.php dan CHANGELOG.md';

    public function handle(): int
    {
        $level = strtolower(trim((string) $this->argument('level')));
        if (! in_array($level, ['major', 'minor', 'patch'], true)) {
            $this->error('Level harus: major, minor, atau patch.');

            return self::INVALID;
        }

        $configPath = config_path('simkas.php');
        if (! File::exists($configPath)) {
            $this->error('Berkas config/simkas.php tidak ditemukan.');

            return self::FAILURE;
        }

        $configContent = File::get($configPath);
        if (! preg_match("/env\\('SIMKAS_VERSION',\\s*'([^']+)'\\)/", $configContent, $m)) {
            $this->error('Tidak dapat membaca versi saat ini dari config/simkas.php (polanya env(\'SIMKAS_VERSION\', \'x.y.z\')).');

            return self::FAILURE;
        }

        $current = $m[1];
        if (! preg_match('/^\d+\.\d+\.\d+$/', $current)) {
            $this->error('Versi saat ini tidak valid semver: '.$current);

            return self::FAILURE;
        }

        $newVersion = $this->bumpSemver($current, $level);
        $replaced = preg_replace(
            "/env\\('SIMKAS_VERSION',\\s*'[^']+'\\)/",
            "env('SIMKAS_VERSION', '".$newVersion."')",
            $configContent,
            1,
            $count
        );

        if ($count !== 1 || ! is_string($replaced)) {
            $this->error('Gagal memperbarui string versi di config/simkas.php.');

            return self::FAILURE;
        }

        File::put($configPath, $replaced);

        $changelogPath = base_path('CHANGELOG.md');
        if (File::exists($changelogPath)) {
            $this->prependChangelogRelease($changelogPath, $newVersion, $this->option('notes') ?? []);
        }

        $this->info("Versi dinaikkan: {$current} → {$newVersion} ({$level}).");
        $this->line('Lanjutkan: commit, push, lalu deploy ke server (git pull).');

        return self::SUCCESS;
    }

    private function bumpSemver(string $version, string $level): string
    {
        $parts = array_map('intval', explode('.', $version));
        $major = $parts[0] ?? 0;
        $minor = $parts[1] ?? 0;
        $patch = $parts[2] ?? 0;

        return match ($level) {
            'major' => ($major + 1).'.0.0',
            'minor' => $major.'.'.($minor + 1).'.0',
            default => $major.'.'.$minor.'.'.($patch + 1),
        };
    }

    /**
     * @param  list<string>  $notes
     */
    private function prependChangelogRelease(string $path, string $version, array $notes): void
    {
        $date = Carbon::now()->format('Y-m-d');
        $bodyLines = array_filter(array_map('trim', $notes), fn ($n) => $n !== '');
        if ($bodyLines === []) {
            $bodyLines = ['Pembaruan versi '.$version.'.'];
        }

        $bullets = implode("\n", array_map(fn ($n) => '- '.$n, $bodyLines));
        $block = <<<MD
## [{$version}] - {$date}

{$bullets}

MD;

        $content = File::get($path);

        if (str_contains($content, '## [Unreleased]')) {
            $content = preg_replace(
                '/(## \[Unreleased\]\s*\R)/',
                '$1'.$block."\n",
                $content,
                1
            );
        } else {
            $content = rtrim($content)."\n\n".$block;
        }

        File::put($path, $content);
    }
}
