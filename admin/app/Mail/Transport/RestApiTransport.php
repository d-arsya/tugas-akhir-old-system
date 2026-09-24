<?php

namespace App\Mail\Transport;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\MessageConverter;

class RestApiTransport extends AbstractTransport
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
     * @param string      $url    REST service endpoint URL
     * @param string|null $apiKey Optional API key
     */
    public function __construct(string $url, ?string $apiKey = null)
    {
        parent::__construct();
        $this->url    = $url;
        $this->apiKey = $apiKey;
    }

    /**
     * Send the email via REST API.
     */
    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        // Collect recipients (to, cc, bcc)
        $to = array_map(
            fn ($addr) => $addr->getAddress(),
            $email->getTo()
        );

        $cc = array_map(
            fn ($addr) => $addr->getAddress(),
            $email->getCc()
        );

        $bcc = array_map(
            fn ($addr) => $addr->getAddress(),
            $email->getBcc()
        );

        $payload = [
            'to'      => count($to) === 1 ? $to[0] : $to,
            'subject' => $email->getSubject(),
        ];

        if ($html = $email->getHtmlBody()) {
            $payload['html'] = $html;
        }

        if ($text = $email->getTextBody()) {
            $payload['text'] = $text;
        } elseif (!isset($payload['html'])) {
            $payload['text'] = $email->getSubject();
        }

        if (!empty($cc)) {
            $payload['ccs'] = $cc;
        }

        if (!empty($bcc)) {
            $payload['bccs'] = $bcc;
        }

        // Handle file attachments — encode as base64 inline
        $attachments = [];
        foreach ($email->getAttachments() as $part) {
            $disposition = $part->getPreparedHeaders()->get('content-disposition');
            $filename    = $disposition ? $disposition->getParameter('filename') : null;

            $attachments[] = [
                'filename' => $filename ?? 'attachment',
                'content'  => base64_encode($part->getBody()),
                'encoding' => 'base64',
                'mimetype' => $part->getMediaType() . '/' . $part->getMediaSubType(),
            ];
        }

        if (!empty($attachments)) {
            $payload['attachments'] = $attachments;
        }

        $headers = ['Content-Type' => 'application/json'];
        if ($this->apiKey) {
            $headers['X-ROJA-EMAIL-KEY'] = $this->apiKey;
        }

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
        } catch (RequestException $e) {
            $responseBody = $e->hasResponse()
                ? (string) $e->getResponse()->getBody()
                : $e->getMessage();

            Log::error('[RestApiTransport] Failed to send email', [
                'to'      => $payload['to'] ?? null,
                'subject' => $payload['subject'] ?? null,
                'error'   => $responseBody,
            ]);

            throw $e;
        }
    }

    public function __toString(): string
    {
        return 'rest-api';
    }
}
