<?php

namespace Tests\Unit\Repository\Member;

use App\Repository\Member\MemberMatch;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

/**
 * Offline tests for the first/last name comparison used to confirm
 * email, phone and name matches.
 */
class MemberMatchNameTest extends TestCase
{
    public static function matchingNames(): array
    {
        return [
            'accent vs plain' => ['Valérie', 'Valerie'],
            'plain vs accent' => ['Valerie', 'Valérie'],
            'case of accented letter' => ['émilie', 'Émilie'],
            'precomposed vs combining' => ["Val\u{00E9}rie", "Vale\u{0301}rie"],
            'trailing space' => ['Valerie ', 'Valerie'],
            'double inner space' => ['Anne  Marie', 'Anne Marie'],
            'hyphenated full name' => ['Anne', 'Anne-Marie'],
            'space separated full name' => ['Anne', 'Anne Marie'],
            'accented short name' => ['Hélène', 'Helene-Sophie'],
            'umlaut vs plain vowel' => ['Jürg', 'Jurg'],
            'umlaut vs transcription u' => ['Jürg', 'Juerg'],
            'umlaut vs transcription a' => ['Bärbel', 'Baerbel'],
            'umlaut vs transcription o' => ['Jörg', 'Joerg'],
            'uppercase umlaut' => ['Ürs', 'Uers'],
            'combining umlaut vs transcription' => ["Ju\u{0308}rg", 'Juerg'],
            'umlaut short name vs transcribed full name' => ['Jürg', 'Juerg-Peter'],
            'french diaeresis' => ['Noël', 'Noel'],
        ];
    }

    public static function nonMatchingNames(): array
    {
        return [
            'prefix without separator' => ['Anna', 'Annalena'],
            'different names' => ['Valerie', 'Valentin'],
            'regex chars are quoted' => ['A.na', 'Anna'],
            'transcription vs plain vowel' => ['Juerg', 'Jurg'],
            'ue is not collapsed to u' => ['Manuel', 'Manul'],
        ];
    }

    #[DataProvider('matchingNames')]
    public function testNamesMatch(string $a, string $b): void
    {
        $this->assertTrue($this->namesMatch($a, $b));
        $this->assertTrue($this->namesMatch($b, $a));
    }

    #[DataProvider('nonMatchingNames')]
    public function testNamesDoNotMatch(string $a, string $b): void
    {
        $this->assertFalse($this->namesMatch($a, $b));
        $this->assertFalse($this->namesMatch($b, $a));
    }

    /**
     * Mirrors how selectByFirstName() and removeWrongNameMatches() call
     * isShortNameOf(): in both directions.
     */
    private function namesMatch(string $a, string $b): bool
    {
        $method = new ReflectionMethod(MemberMatch::class, 'isShortNameOf');

        return $method->invoke(null, $a, $b) || $method->invoke(null, $b, $a);
    }
}
