<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Password;

class ResetPassword extends Notification
{
    use Queueable;

    /**
     * token
     *
     * @var mixed
     */
    public $token;

    /**
     * provider
     *
     * @var mixed
     */
    public $provider;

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
    public function __construct($token, $provider = 'user', $setting_school)
    {
        $this->token = $token;
        $this->provider = $provider;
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
            ->subject($this->setting_school->name ? $this->setting_school->name . ' - Reset Password' : config('app.name') . ' - Reset Password')
            ->from(config('mail.from.address'), $this->setting_school->name === null ? config('mail.from.name') : $this->setting_school->name)
            ->markdown('emails.reset-password', [
                'token' => $this->token,
                'provider' => $this->provider,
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

    /**
     * Generate url untuk reset password
     *
     * @param $notifiable
     *
     * @return void
     */
    protected function createResetPasswordUrl($notifiable)
    {
        return url(route('password.showCreateForm', [
            'token' => Password::createToken($notifiable),
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));
    }
}
