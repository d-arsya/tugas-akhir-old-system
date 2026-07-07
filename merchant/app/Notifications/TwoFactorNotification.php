<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorNotification extends Notification
{
    use Queueable;

    /**
     * Data sekolah
     *
     * @var mixed
     */
    public $setting_school;

    /**
     * two factor auth code
     *
     * @var mixed
     */
    public $code;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($code, $setting_school)
    {
        $this->code = $code;
        $this->setting_school = $setting_school;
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
            ->subject($this->setting_school->name ? $this->setting_school->name . ' - Two factor authentication' : config('app.name') . ' - Two factor authentication')
            ->from(config('mail.from.address'), $this->setting_school->name === null ? config('mail.from.name') : $this->setting_school->name)
            ->markdown('emails.two-factor', [
                'code'              => $this->code,
                'merchant'          => $notifiable,
                'setting_school'    => $this->setting_school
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
