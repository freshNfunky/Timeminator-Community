<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Every shipped locale catalog must stay in lockstep with the German base
 * (`lang/de.php`): cover every key, add no stray keys, and keep the same
 * `:placeholder` / `%s` tokens so a translated string cannot silently drop
 * or add an interpolation. Driven off I18n::SUPPORTED, so a newly supported
 * locale is checked automatically (guards the pl/ru added for v1.0.2).
 */
final class LocaleCatalogCoverageTest extends TestCase
{
    /** @return array<string,string> */
    private function catalog(string $code): array
    {
        $file = APP_ROOT . '/lang/' . $code . '.php';
        self::assertFileExists($file, "lang/$code.php is missing");
        $data = require $file;
        self::assertIsArray($data, "lang/$code.php must return an array");
        return $data;
    }

    /** @return list<string> sorted interpolation tokens in a string */
    private function tokens(string $s): array
    {
        preg_match_all('/:[a-z_][a-z0-9_]*|%[sd]/i', $s, $m);
        $t = $m[0];
        sort($t);
        return $t;
    }

    public function testEachSupportedLocaleMatchesTheGermanBase(): void
    {
        $de = $this->catalog(I18n::DEFAULT);
        $deKeys = array_keys($de);

        $targets = array_values(array_filter(
            I18n::SUPPORTED,
            static fn (string $c): bool => $c !== I18n::DEFAULT
        ));
        self::assertNotEmpty($targets, 'expected at least one non-default locale');

        foreach ($targets as $code) {
            $cat = $this->catalog($code);

            $missing = array_diff($deKeys, array_keys($cat));
            self::assertSame([], array_values($missing),
                "lang/$code.php is missing keys present in de.php: "
                . implode(', ', array_slice(array_values($missing), 0, 20)));

            $stray = array_diff(array_keys($cat), $deKeys);
            self::assertSame([], array_values($stray),
                "lang/$code.php has keys absent from de.php: "
                . implode(', ', array_slice(array_values($stray), 0, 20)));

            $badPlaceholders = [];
            foreach ($de as $key => $german) {
                if (!isset($cat[$key])) { continue; }
                if ($this->tokens((string) $german) !== $this->tokens((string) $cat[$key])) {
                    $badPlaceholders[] = $key;
                }
            }
            self::assertSame([], $badPlaceholders,
                "lang/$code.php placeholder tokens differ from de.php for: "
                . implode(', ', array_slice($badPlaceholders, 0, 20)));
        }
    }
}
