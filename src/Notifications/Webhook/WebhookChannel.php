<?php

namespace Exceedone\Exment\Notifications\Webhook;

use Exceedone\Exment\Jobs\WebhookSendJob;
use Illuminate\Notifications\Notification;
use GuzzleHttp\Client as HttpClient;

class WebhookChannel
{
    /**
     * The HTTP client instance.
     *
     * @var \GuzzleHttp\Client
     */
    protected $http;

    /**
     * Create a new Webhook channel instance.
     *
     * @param  \GuzzleHttp\Client  $http
     * @return void
     */
    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    /**
     * Notify
     *
     * @param  mixed  $notifiable
     * @param  WebhookSendJob  $notification
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        if (! $url = $notifiable->routeNotificationFor('webhook', $notification)) {
            return;
        }

        $this->http->post($url, $this->buildJsonPayload(
            $notification->toWebhook($notifiable)
        ));
    }

    /**
     * Build up a JSON payload for the Webhook.
     *
     * @param  WebhookMessage  $message
     * @return array
     */
    protected function buildJsonPayload($message)
    {
        $payload = [
            'title' => $message->title,
            'content' => $message->content,
        ];

        // Merge additional data if provided
        if (!empty($message->data)) {
            $payload = array_merge($payload, $message->data);
        }

        return [
            'json' => $payload,
        ];
    }
}
