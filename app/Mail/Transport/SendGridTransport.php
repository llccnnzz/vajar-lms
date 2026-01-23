<?php

namespace App\Mail\Transport;

use Illuminate\Mail\Transport\Transport;
use SendGrid;
use SendGrid\Mail\Mail;
use Swift_Mime_SimpleMessage;

class SendGridTransport extends Transport
{
    /**
     * The SendGrid API key.
     *
     * @var string
     */
    protected $apiKey;

    /**
     * Create a new SendGrid transport instance.
     *
     * @param string $apiKey
     * @return void
     */
    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    /**
     * Send the given message.
     *
     * @param Swift_Mime_SimpleMessage $message
     * @param string[] $failedRecipients
     * @return int
     */
    public function send(Swift_Mime_SimpleMessage $message, &$failedRecipients = null)
    {
        $this->beforeSendPerformed($message);

        $email = new Mail();

        // Set from address
        $from = $message->getFrom();
        if ($from) {
            foreach ($from as $address => $name) {
                $email->setFrom($address, $name ?: null);
                break;
            }
        }

        // Set subject
        $email->setSubject($message->getSubject());

        // Set to addresses
        $to = $message->getTo();
        if ($to) {
            foreach ($to as $address => $name) {
                $email->addTo($address, $name ?: null);
            }
        }

        // Set CC addresses
        $cc = $message->getCc();
        if ($cc) {
            foreach ($cc as $address => $name) {
                $email->addCc($address, $name ?: null);
            }
        }

        // Set BCC addresses
        $bcc = $message->getBcc();
        if ($bcc) {
            foreach ($bcc as $address => $name) {
                $email->addBcc($address, $name ?: null);
            }
        }

        // Set reply-to addresses
        $replyTo = $message->getReplyTo();
        if ($replyTo) {
            foreach ($replyTo as $address => $name) {
                $email->setReplyTo($address, $name ?: null);
                break;
            }
        }

        // Set content (HTML and plain text)
        $body = $message->getBody();
        $contentType = $message->getContentType();

        if ($contentType === 'text/html' || $contentType === 'multipart/alternative') {
            $email->addContent('text/html', $body);

            // Check for plain text alternative
            foreach ($message->getChildren() as $child) {
                if ($child->getContentType() === 'text/plain') {
                    $email->addContent('text/plain', $child->getBody());
                    break;
                }
            }
        } elseif ($contentType === 'text/plain') {
            $email->addContent('text/plain', $body);
        } else {
            // Default to HTML
            $email->addContent('text/html', $body);
        }

        // Handle attachments
        foreach ($message->getChildren() as $attachment) {
            if ($attachment instanceof \Swift_Attachment || $attachment instanceof \Swift_Image) {
                $email->addAttachment(
                    base64_encode($attachment->getBody()),
                    $attachment->getContentType(),
                    $attachment->getFilename(),
                    $attachment->getDisposition(),
                    $attachment->getId()
                );
            }
        }

        // Send the email
        $sendGrid = new SendGrid($this->apiKey);
        $response = $sendGrid->send($email);

        // Check for errors
        $statusCode = $response->statusCode();
        if ($statusCode >= 400) {
            throw new \RuntimeException(
                'SendGrid API error: ' . $response->body(),
                $statusCode
            );
        }

        $this->sendPerformed($message);

        return $this->numberOfRecipients($message);
    }
}
