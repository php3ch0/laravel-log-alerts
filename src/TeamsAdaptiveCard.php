<?php

namespace Seadragon\LaravelLogAlerts;

class TeamsAdaptiveCard
{
    /**
     * Wrap notification text in an Adaptive Card payload for Teams Workflows.
     *
     * @return array<string, mixed>
     */
    public static function fromText($text)
    {
        return array(
            '$schema' => 'http://adaptivecards.io/schemas/adaptive-card.json',
            'type' => 'AdaptiveCard',
            'version' => '1.2',
            'body' => array(
                array(
                    'type' => 'TextBlock',
                    'text' => $text,
                    'wrap' => true,
                ),
            ),
        );
    }
}
