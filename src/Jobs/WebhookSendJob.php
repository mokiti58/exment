<?php

namespace Exceedone\Exment\Jobs;

use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Exceedone\Exment\Notifications\Webhook\WebhookMessage;
use Exceedone\Exment\Notifications\Webhook\WebhookChannel;

class WebhookSendJob extends Notification implements ShouldQueue
{
    use JobTrait;

    protected $content;
    protected $subject;
    protected $data;

    /**
     * Create a new notification instance.
     *
     * @param string $subject
     * @param string $content
     * @param array $data
     * @return void
     */
    public function __construct($subject, $content, $data = [])
    {
        $this->content = $content;
        $this->subject = $subject;
        $this->data = $data;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [WebhookChannel::class];
    }

    /**
     * Get the webhook representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return WebhookMessage
     */
    public function toWebhook($notifiable)
    {
        return (new WebhookMessage())
            ->content($this->content)
            ->title($this->subject)
            ->data($this->data);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
