<?php

declare(strict_types=1);

namespace ICO\Tests\Unit\View;

use FilesystemIterator;
use ICO\View\Icon;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class IconTest extends TestCase
{
    public function testSvgFollowsTextColorAndIsHiddenFromScreenReaders(): void
    {
        $svg = Icon::svg('trash');

        $this->assertStringContainsString('class="icon icon-trash"', $svg);
        $this->assertStringContainsString('stroke="currentColor"', $svg);
        $this->assertStringContainsString('aria-hidden="true"', $svg);
    }

    public function testUnknownIconIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Icon::svg('inconnue');
    }

    public function testInterfaceContainsNoEmojiAndOnlyKnownIcons(): void
    {
        $projectRoot = dirname(__DIR__, 3);

        foreach (['src', 'js'] as $directory) {
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator("{$projectRoot}/{$directory}", FilesystemIterator::SKIP_DOTS),
            );

            /** @var SplFileInfo $file */
            foreach ($files as $file) {
                $content = (string) file_get_contents($file->getPathname());

                $this->assertDoesNotMatchRegularExpression(
                    '/[\x{2600}-\x{27BF}\x{2B00}-\x{2BFF}\x{FE0F}\x{1F000}-\x{1FAFF}]/u',
                    str_replace('✕', '', $content),
                    "Émoji trouvé dans {$file->getPathname()}",
                );

                preg_match_all("/\\bicon\\('([a-z]+)'\\)/", $content, $matches);
                foreach ($matches[1] as $name) {
                    $this->assertNotSame('', Icon::svg($name));
                }
            }
        }
    }
}
