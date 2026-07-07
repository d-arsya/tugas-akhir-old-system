<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class VerifyEmailNotification extends Notification
{
    use Queueable;

    /**
     * Data sekolah
     *
     * @var mixed
     */
    public $setting_school;

    /**
     * Url email verifikasi
     *
     * @var mixed
     */
    public $verifyUrl;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($verifyUrl, $setting_school)
    {
        $this->setting_school = $setting_school;
        $this->verifyUrl = $verifyUrl;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject($this->setting_school->name ? $this->setting_school->name . ' - Email Verification' : config('app.name') . ' - Email Verification')
            ->from(config('mail.from.address'), $this->setting_school->name === null ? config('mail.from.name') : $this->setting_school->name)
            ->markdown('emails.verify', [
                'setting_school'    => $this->setting_school,
                'merchant'          => $notifiable,
                'url'               => $this->verifyUrl
            ]);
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
