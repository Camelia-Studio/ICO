<?php

declare(strict_types=1);

namespace ICO\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class HtaccessTest extends TestCase
{
    #[DataProvider('fileProvider')]
    public function testFileAccess(string $fileName, bool $denied): void
    {
        self::assertSame($denied, $this->isDenied($fileName));
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function fileProvider(): iterable
    {
        yield 'configuration' => ['config.txt', true];
        yield "métadonnées d'album" => ['infos.txt', true];
        yield 'version' => ['version.txt', true];
        yield 'extension en majuscules' => ['NOTES.TXT', true];
        yield 'base de données' => ['database.sqlite', true];
        yield 'image' => ['photo.jpg', false];
        yield 'image au nom trompeur' => ['photo.txt.jpg', false];
        yield 'feuille de style' => ['base.css', false];
        yield "point d'entrée" => ['index.php', false];
    }

    private function isDenied(string $fileName): bool
    {
        $htaccess = (string) file_get_contents(dirname(__DIR__, 2) . '/.htaccess');
        preg_match_all('~<FilesMatch "([^"]+)">\s+Order allow,deny\s+Deny from all\s+</FilesMatch>~', $htaccess, $matches);

        return array_any(
            $matches[1],
            static fn (string $pattern): bool => preg_match('{' . $pattern . '}', $fileName) === 1,
        );
    }
}
