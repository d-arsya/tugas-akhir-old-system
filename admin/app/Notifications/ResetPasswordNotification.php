<?php

namespace App\Notifications;

use App\Models\SettingSchool;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($token, $email, $provider = 'user', $user = null)
    {
        $this->token = $token;
        $this->email = $email;
        $this->provider = $provider;
        $this->user = $user;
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
        $setting = SettingSchool::first();
        return (new MailMessage)
            ->subject(''. $setting->name == null ? config('app.name') . ' - Reset Password' : $setting->name .' - Reset Password')
            ->from(config('mail.from.address'), $setting->name == null ? config('mail.from.name') : $setting->name)
            ->markdown('emails.reset-password', ['token' => $this->token, 'email' => $this->email, 'provider' => $this->provider, 'user' => $this->user, 'setting' => $setting]);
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
