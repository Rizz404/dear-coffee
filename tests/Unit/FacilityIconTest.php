<?php

namespace Tests\Unit;

use App\Models\CafeKnowledgeItem;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class FacilityIconTest extends TestCase
{
    /**
     * @param  list<string>  $tags
     */
    #[DataProvider('facilities')]
    public function test_icons_match_whole_words_only(string $title, array $tags, string $icon): void
    {
        $this->assertSame($icon, (new CafeKnowledgeItem(['title' => $title, 'tags' => $tags]))->iconName());
    }

    /**
     * @return array<string, array{string, list<string>, string}>
     */
    public static function facilities(): array
    {
        return [
            '"acara" is not a car' => ['Acara privat dan katering', ['acara', 'private'], 'event'],
            '"delivery" is not live music' => ['Pesan antar dan bawa pulang', ['delivery', 'gofood'], 'delivery'],
            '"workshop" is not a workspace' => ['Workshop kopi dan cupping', ['workshop'], 'event'],
            'a plural still matches' => ['Power outlets', [], 'power'],
        ];
    }
}
