<?php

namespace Seadragon\LaravelLogAlerts\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Seadragon\LaravelLogAlerts\TeamsAdaptiveCard;
use Throwable;

class TestTeamsNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'log-alerts:test-teams';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test log alert notification to the configured Teams webhook';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $webhookUrl = config('log-alerts.teams_webhook_url');
        if (!is_string($webhookUrl) || trim($webhookUrl) === '') {
            $this->error('Set TEAMS_WEBHOOK_URL in the application .env file to test Teams delivery.');

            return 1;
        }

        if (filter_var($webhookUrl, FILTER_VALIDATE_URL) === false || parse_url($webhookUrl, PHP_URL_SCHEME) !== 'https') {
            $this->error('Set a valid HTTPS TEAMS_WEBHOOK_URL in the application .env file.');

            return 1;
        }

        $siteName = config('app.name') ?: basename(base_path());
        $message = 'This is a test log alert notification from '.$siteName.'.';

        try {
            $response = Http::timeout(10)->post($webhookUrl, TeamsAdaptiveCard::fromText($message));
            if (!$response->successful()) {
                $this->error('Could not send the test log alert to Teams: the webhook returned HTTP '.$response->status().'.');

                return 1;
            }
        } catch (Throwable $exception) {
            // Avoid exposing the webhook URL, which may be included in transport exception messages.
            $this->error('Could not send the test log alert to Teams because the webhook request failed.');

            return 1;
        }

        $this->info('Sent a test log alert notification to Teams for '.$siteName.'.');

        return 0;
    }
}
