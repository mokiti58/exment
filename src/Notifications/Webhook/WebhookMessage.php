<?php

namespace Exceedone\Exment\Notifications\Webhook;

class WebhookMessage
{
    /**
     * The text content of the message.
     *
     * @var string
     */
    public $content;

    /**
     * The text title of the message.
     *
     * @var string
     */
    public $title;

    /**
     * Additional payload data.
     *
     * @var array
     */
    public $data = [];

    /**
     * Set the content of the Webhook message.
     *
     * @param  string  $content
     * @return $this
     */
    public function content($content)
    {
        $this->content = $content;

        return $this;
    }

    /**
     * Set the title of the Webhook message.
     *
     * @param  string  $title
     * @return $this
     */
    public function title($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Set additional data for the Webhook message.
     *
     * @param  array  $data
     * @return $this
     */
    public function data(array $data)
    {
        $this->data = $data;

        return $this;
    }
}
