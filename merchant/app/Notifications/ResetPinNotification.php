<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPinNotification extends Notification
{
    use Queueable;

    /**
     * token
     *
     * @var mixed
     */
    public $token;

    /**
     * Data sekolah
     *
     * @var mixed
     */
    public $setting_school;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($token, $setting_school)
    {
        $this->token          = $token;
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
            ->subject($this->setting_school->name ? $this->setting_school->name . ' - Reset Pin' : config('app.name') . ' - Reset Pin')
            ->from(config('mail.from.address'), $this->setting_school->name === null ? config('mail.from.name') : $this->setting_school->name)
            ->markdown('emails.reset-pin', [
                'token' => $this->token,
                'user' => $notifiable,
                'setting_school' => $this->setting_school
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
