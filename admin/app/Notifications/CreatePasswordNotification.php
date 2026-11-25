<?php

namespace App\Notifications;

use App\Models\SettingSchool;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Password;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class CreatePasswordNotification extends Notification
{
    use Queueable;

    protected $user;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($user = null)
    {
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
            ->subject('' . $setting->name == null ? config('app.name') . ' - Anda telah didaftarkan sebagai admin' : $setting->name . ' - Anda telah didaftarkan sebagai admin')
            ->from(config('mail.from.address'), $setting->name == null ? config('mail.from.name') : $setting->name)
            ->markdown('emails.create-password', ['url' => $this->createResetPasswordUrl($notifiable), 'user' => $this->user, 'setting_school' => $setting]);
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
