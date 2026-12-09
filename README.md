# Laravel Log Alerts

**Version: 0.0.5**

Composer package that checks Laravel's standard log files once per day and sends
a concise summary of recent `EMERGENCY`, `ALERT`, `CRITICAL`, and `ERROR` entries
by email and, optionally, to a Microsoft Teams channel.

## Requirements

- PHP 7.3 or later
- Laravel 8 through 13
- An application mail transport configured in `.env`
- A Microsoft Teams Workflows webhook URL if Teams notifications are desired

## Install

Install the package from [Packagist](https://packagist.org/packages/seadragon/laravel-log-alerts):

```sh
composer require seadragon/laravel-log-alerts:^0.0.5
```

Laravel package auto-discovery registers the service provider. Set the
notification recipient and mail transport in the application's `.env`:

```dotenv
DEVELOPER_EMAIL=your@email.com
MAIL_MAILER=smtp
# Configure the remaining MAIL_* values for your mail provider.

# Optional: omit or leave blank to disable Teams notifications.
TEAMS_WEBHOOK_URL=https://your-teams-workflow-webhook-url
```

The package reads `DEVELOPER_EMAIL` as the email destination and sends the same
summary to the Teams channel configured by `TEAMS_WEBHOOK_URL`. The summary
includes the application's configured name (`APP_NAME`) and the same log details
as the email. If `TEAMS_WEBHOOK_URL` is unset or blank, Teams delivery is skipped
and email delivery continues normally. The webhook URL is a secret; don't commit
it to source control.

### Configure the Teams webhook

1. In Microsoft Teams, open the target channel and select **More options (…)**
   next to its name, then choose **Workflows**.
2. Find and select the **Send webhook alerts to a channel** template. Configure
   its required connection or sign-in details and confirm it posts to the target
   channel.
3. Save the workflow and copy the generated webhook URL. The package sends a
   root Adaptive Card payload (`type: AdaptiveCard`), which is the shape expected
   by the Teams **Post card in a chat or channel** action when it uses the
   incoming request body as the card.
4. Add that URL to the Laravel application's `.env` file:

   ```dotenv
   TEAMS_WEBHOOK_URL=https://your-generated-workflow-webhook-url
   ```

5. If Laravel configuration is cached, refresh it:

   ```sh
   php artisan config:cache
   ```

The generated URL is the credential used by this package; keep it secret and
don't commit it to source control. Leave `TEAMS_WEBHOOK_URL` unset or blank to
disable Teams delivery while keeping email notifications enabled. Use a Workflows
webhook rather than the retired legacy Teams Incoming Webhook connector. See
[Microsoft's incoming webhook guidance](https://learn.microsoft.com/en-us/microsoftteams/platform/webhooks-and-connectors/how-to/add-incoming-webhook)
for details. Teams delivery errors do not print the webhook URL or transport
exception details; an HTTP failure reports only its status code.

Email and Teams alerts are sent only when `APP_ENV=production`. In other
environments the command reports that it skipped sending; `--dry-run` still
displays the summary without sending notifications. A failure in one configured
channel does not prevent delivery to the other channel.

## How it works

The package registers `log-alerts:email` and schedules it daily at 08:00 UTC. It
scans:

- `storage/logs/laravel.log`
- `storage/logs/laravel-YYYY-MM-DD.log` files spanning the last 24-hour window

Only entries in the last 24 hours are included. Repeated messages are grouped;
the email contains counts, short first-line summaries, and the exception source
file and line number when available. Other structured log context and stack
traces are omitted. No notifications are sent when there are no matching
entries.

Preview the report without sending an email:

```sh
php artisan log-alerts:email --dry-run
```

## Test notification delivery

Send a test message to the configured email recipient or Teams channel:

```sh
php artisan log-alerts:test-email
php artisan log-alerts:test-teams
```

Each command tests only its corresponding channel and requires that channel's
configuration (`DEVELOPER_EMAIL` and mail transport for email;
`TEAMS_WEBHOOK_URL` for Teams). Unlike the scheduled alert command, these manual
test commands send in any `APP_ENV`, including local and staging. They send a
short test message containing the configured `APP_NAME`, not the recent log
summary.

The Laravel scheduler must be invoked by the host once per minute. Add the
following cron entry for each application using the package:

```cron
* * * * * cd /path/to/application && php artisan schedule:run >> /dev/null 2>&1
```

## Distribution

The package is published on [Packagist](https://packagist.org/packages/seadragon/laravel-log-alerts).
Its source code is hosted at
[github.com/php3ch0/laravel-log-alerts](https://github.com/php3ch0/laravel-log-alerts).

## Development

```sh
composer install
composer test
```
