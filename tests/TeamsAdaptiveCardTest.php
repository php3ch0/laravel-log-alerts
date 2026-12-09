<?php

namespace Seadragon\LaravelLogAlerts\Tests;

use PHPUnit\Framework\TestCase;
use Seadragon\LaravelLogAlerts\TeamsAdaptiveCard;

class TeamsAdaptiveCardTest extends TestCase
{
    public function test_it_builds_a_valid_adaptive_card_root_payload()
    {
        $text = 'Laravel log summary for Example App';
        $card = TeamsAdaptiveCard::fromText($text);

        $this->assertSame('AdaptiveCard', $card['type']);
        $this->assertSame('1.2', $card['version']);
        $this->assertSame($text, $card['body'][0]['text']);
        $this->assertSame('TextBlock', $card['body'][0]['type']);
        $this->assertTrue($card['body'][0]['wrap']);
    }
}
