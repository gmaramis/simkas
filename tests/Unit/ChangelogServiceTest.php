<?php

namespace Tests\Unit;

use App\Services\ChangelogService;
use Tests\TestCase;

class ChangelogServiceTest extends TestCase
{
    public function test_parse_releases_reads_changelog_file(): void
    {
        $releases = ChangelogService::parseReleases(5);

        $this->assertNotEmpty($releases);
        $this->assertArrayHasKey('version', $releases[0]);
        $this->assertArrayHasKey('body', $releases[0]);
        $this->assertMatchesRegularExpression('/^\d+\.\d+\.\d+$/', $releases[0]['version']);
    }

    public function test_body_to_html_returns_empty_for_blank(): void
    {
        $this->assertSame('', ChangelogService::bodyToHtml(''));
        $this->assertSame('', ChangelogService::bodyToHtml('   '));
    }

    public function test_body_to_html_wraps_markdown_line(): void
    {
        $html = ChangelogService::bodyToHtml('- Satu entri');
        $this->assertStringContainsString('<li>', $html);
        $this->assertStringContainsString('Satu entri', $html);
    }
}
