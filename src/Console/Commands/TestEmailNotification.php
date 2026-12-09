<?php

namespace Seadragon\LaravelLogAlerts\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class TestEmailNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'log-alerts:test-email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test log alert email to the configured recipient';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $recipient = config('log-alerts.recipient');
        if (!is_string($recipient) || filter_var($recipient, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Set a valid DEVELOPER_EMAIL in the application .env file.');

            return 1;
        }

        $siteName = config('app.name') ?: basename(base_path());
        $message = 'This is a test log alert notification from '.$siteName.'.';

        try {
            Mail::raw($message, function ($mailMessage) use ($recipient, $siteName) {
                $mailMessage->to($recipient)
                    ->subject('['.$siteName.'] Laravel log alert test');
            });
        } catch (Throwable $exception) {
            $this->error('Could not send the test log alert email: '.$exception->getMessage());

            return 1;
        }

        $this->info('Sent a test log alert email to '.$recipient.'.');

        return 0;
    }
}
