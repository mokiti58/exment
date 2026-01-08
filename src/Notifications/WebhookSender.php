<?php

namespace Exceedone\Exment\Notifications;

use Illuminate\Notifications\Notifiable;
use Exceedone\Exment\Model\Define;
use Exceedone\Exment\Jobs;

class WebhookSender extends SenderBase
{
    use Notifiable;
    use WebhookTrait;

    /**
     * Additional data for webhook payload.
     *
     * @var array
     */
    protected $data;

    /**
     * Create a new notification instance.
     *
     * @param string $webhook_url
     * @param string $subject
     * @param string $body
     * @param array $options
     * @return void
     */
    public function __construct($webhook_url, $subject, $body, array $options = [])
    {
        $this->subject = $subject;
        $this->body = $body;
        $this->webhook_url = $webhook_url;
        $this->data = $options['data'] ?? [];
    }

    /**
     * Initialize $this
     *
     * @param string $webhook_url
     * @param string $subject
     * @param string $body
     * @param array $options
     * @return WebhookSender
     */
    public static function make($webhook_url, $subject, $body, array $options = []): WebhookSender
    {
        return new self($webhook_url, $subject, $body, $options);
    }

    /**
     * Route notification for webhook.
     *
     * @return string
     */
    protected function routeNotificationForWebhook()
    {
        return $this->webhook_url;
    }

    /**
     * Send notify
     *
     * @return void
     */
    public function send()
    {
        // replace word
        $webhook_content = $this->editContent();
        // send webhook message
        $this->notify(new Jobs\WebhookSendJob($this->subject, $webhook_content, $this->data));
    }

    /**
     * Replace URL to markdown format.
     *
     * @return string
     */
    protected function editContent()
    {
        $content = $this->body;
        preg_match_all(Define::RULES_REGEX_LINK_FORMAT, $content, $matches);

        // @phpstan-ignore-next-line
        if (isset($matches)) {
            for ($i = 0; $i < count($matches[1]); $i++) {
                $match = $matches[1][$i];
                $matchString = $matches[0][$i];
                $matchName = $matches[2][$i];
                $str = "[$matchName]($match)";
                $content = str_replace($matchString, $str, $content);
            }
        }

        // replace <br />
        return replaceBreak($content, false);
    }
}
