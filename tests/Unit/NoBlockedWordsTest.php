<?php

namespace Tests\Unit;

use App\Rules\NoBlockedWords;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class NoBlockedWordsTest extends TestCase
{
    /** @return array<string, array{string}> */
    public static function blocked(): array
    {
        return [
            'a listed word' => ['This job is shit'],
            'any case' => ['SHIT happens'],
            'a longer word from a stem' => ['A fucking great team'],
            'letter swaps' => ['$h1t code'],
            'next to punctuation' => ['Great pay (porn)!'],
            'a phrase' => ['Join our crypto giveaway'],
        ];
    }

    /** @return array<string, array{string}> */
    public static function allowed(): array
    {
        return [
            'ordinary text' => ['Senior Software Engineer'],
            'a word containing a listed word' => ['Executive assistant in Scunthorpe'],
            'a word starting with an exact-only entry' => ['Cocktail bar developer, dickens fan'],
            'numbers' => ['5 years of experience, 100% remote'],
        ];
    }

    #[DataProvider('blocked')]
    public function test_it_rejects_blocked_words(string $text): void
    {
        $validator = Validator::make(['description' => $text], ['description' => [new NoBlockedWords]]);

        $this->assertTrue($validator->fails());
        $this->assertSame('The description contains words that aren’t allowed.', $validator->errors()->first('description'));
    }

    #[DataProvider('allowed')]
    public function test_it_allows_ordinary_text(string $text): void
    {
        $this->assertFalse(Validator::make(['description' => $text], ['description' => [new NoBlockedWords]])->fails());
    }
}
