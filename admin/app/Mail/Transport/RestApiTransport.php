<?php

namespace App\Mail\Transport;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;
use Swift_Events_EventDispatcher;
use Swift_Events_EventListener;
use Swift_Events_SendEvent;
use Swift_Mime_SimpleMessage;
use Swift_Transport;

class RestApiTransport implements Swift_Transport
{
    /**
     * REST email service endpoint.
     *
     * @var string
     */
    private string $url;

    /**
     * API key sent as X-ROJA-EMAIL-KEY header.
     *
     * @var string|null
     */
    private ?string $apiKey;

    /**
     * SwiftMailer event dispatcher (required by the interface).
     *
     * @var Swift_Events_EventDispatcher
     */
    private Swift_Events_EventDispatcher $eventDispatcher;

    /**
     * @param string                       $url             REST service endpoint URL
     * @param string|null                  $apiKey          Optional API key
     * @param Swift_Events_EventDispatcher $eventDispatcher Injected by Laravel's SwiftMailer factory
     */
    public function __construct(
        string $url,
        ?string $apiKey,
        Swift_Events_EventDispatcher $eventDispatcher
    ) {
        $this->url             = $url;
        $this->apiKey          = $apiKey;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function isStarted(): bool
    {
        return true;
    }

    public function start(): void {}

    public function stop(): void {}

    public function ping(): bool
    {
        return true;
    }

    /**
     * Send the message via REST API.
     *
     * @param Swift_Mime_SimpleMessage $message
     * @param string[]|null            $failedRecipients
     * @return int Number of accepted recipients
     */
    public function send(Swift_Mime_SimpleMessage $message, &$failedRecipients = null): int
    {
        // Fire beforeSendPerformed event
        if ($evt = $this->eventDispatcher->createSendEvent($this, $message)) {
            $this->eventDispatcher->dispatchEvent($evt, 'beforeSendPerformed');
            if ($evt->bubbleCancelled()) {
                return 0;
            }
        }

        $to = array_keys((array) $message->getTo());

        $payload = [
            'to'      => count($to) === 1 ? $to[0] : $to,
            'subject' => $message->getSubject(),
        ];

        // Extract HTML and plain-text body parts from children
        foreach ($message->getChildren() as $part) {
            if ($part instanceof \Swift_MimePart) {
                if ($part->getContentType() === 'text/html') {
                    $payload['html'] = $part->getBody();
                } elseif ($part->getContentType() === 'text/plain') {
                    $payload['text'] = $part->getBody();
                }
            }
        }

        // Top-level body — for Blade/Markdown emails the body is always HTML.
        // SwiftMailer reports the message content-type as "multipart/alternative"
        // (not "text/html") when children exist, so checking content-type here is
        // unreliable. We always treat the top-level body as HTML.
        if (!isset($payload['html']) && $message->getBody()) {
            $payload['html'] = $message->getBody();
        }

        if (!isset($payload['html']) && !isset($payload['text'])) {
            $payload['text'] = $message->getSubject();
        }

        // CC / BCC
        $cc  = array_keys((array) $message->getCc());
        $bcc = array_keys((array) $message->getBcc());
        if (!empty($cc))  $payload['ccs']  = $cc;
        if (!empty($bcc)) $payload['bccs'] = $bcc;

        // File attachments — encoded as base64 inline
        $attachments = [];
        foreach ($message->getChildren() as $child) {
            if ($child instanceof \Swift_Attachment) {
                $attachments[] = [
                    'filename' => $child->getFilename(),
                    'content'  => base64_encode($child->getBody()),
                    'encoding' => 'base64',
                    'mimetype' => $child->getContentType(),
                ];
            }
        }
        if (!empty($attachments)) {
            $payload['attachments'] = $attachments;
        }

        $headers = ['Content-Type' => 'application/json'];
        if ($this->apiKey) {
            $headers['X-ROJA-EMAIL-KEY'] = $this->apiKey;
        }

        $recipientCount = count($to) + count($cc) + count($bcc);

        try {
            $client = new Client(['timeout' => 10]);
            $client->post($this->url, [
                'headers' => $headers,
                'json'    => $payload,
            ]);

            Log::info('[RestApiTransport] Email sent', [
                'to'      => $payload['to'],
                'subject' => $payload['subject'],
            ]);

            if ($evt) {
                $evt->setResult(Swift_Events_SendEvent::RESULT_SUCCESS);
                $this->eventDispatcher->dispatchEvent($evt, 'sendPerformed');
            }
        } catch (RequestException $e) {
            $responseBody = $e->hasResponse()
                ? (string) $e->getResponse()->getBody()
                : $e->getMessage();

            Log::error('[RestApiTransport] Failed to send email', [
                'to'      => $payload['to'] ?? null,
                'subject' => $payload['subject'] ?? null,
                'error'   => $responseBody,
            ]);

            if ($evt) {
                $evt->setResult(Swift_Events_SendEvent::RESULT_FAILED);
                $this->eventDispatcher->dispatchEvent($evt, 'sendPerformed');
            }

            throw $e;
        }

        return $recipientCount;
    }

    public function registerPlugin(Swift_Events_EventListener $plugin): void
    {
        $this->eventDispatcher->bindEventListener($plugin);
    }
}
