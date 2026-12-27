<?php

declare(strict_types=1);

namespace ICO\Tests\Unit\View;

use ICO\View\ViewRenderer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CharteLayoutTest extends TestCase
{
    /**
     * @return array<string, array{string, array<string, mixed>}>
     */
    public static function pages(): array
    {
        return [
            'public' => ['pages/albums', [
                'current_album_info' => ['title' => 'Albums', 'description' => ''],
                'breadcrumbs'        => [],
                'albums'             => [],
                'site_title'         => 'Ma galerie',
            ]],
            'administration' => ['pages/admin-login', [
                'error'           => null,
                'vestikanEnabled' => false,
            ]],
        ];
    }

    /**
     * @param array<string, mixed> $context
     */
    #[DataProvider('pages')]
    public function testLayoutLoadsCharteAndSharedHeader(string $template, array $context): void
    {
        $projectRoot = dirname(__DIR__, 3);
        $renderer    = new ViewRenderer($projectRoot . '/src/View');
        $renderer->addGlobal('version', 'test');
        $renderer->addGlobal('favicon_file', 'favicon.png');
        $renderer->addGlobal('social_links', []);
        $renderer->addGlobal('site_name', 'Ma galerie');

        ob_start();
        $renderer->render($template, $context);
        $output = (string) ob_get_clean();

        foreach (['jetons', 'exemples', 'composants', 'theme'] as $sheet) {
            $this->assertStringContainsString("css/charte/{$sheet}.css?v=test", $output);
            $this->assertFileExists("{$projectRoot}/css/charte/{$sheet}.css");
        }

        $this->assertStringContainsString('<span>Ma galerie</span>', $output);
        $this->assertStringContainsString('aria-current="page"', $output);
    }
}
