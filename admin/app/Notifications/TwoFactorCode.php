<?php

namespace App\Notifications;

use App\Models\SettingSchool;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorCode extends Notification
{
    use Queueable;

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
    public function __construct($code,  $user)
    {
        $this->code = $code;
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
            ->subject(''. $setting->name == null ? config('app.name') . ' - Two Factor Authentication' : $setting->name .' - Two Factor Authentication')
            ->from(config('mail.from.address'), $setting->name == null ? config('mail.from.name') : $setting->name)
            ->markdown('emails.two-factor', ['code' => $this->code, 'user' => $this->user, 'setting' => $setting])
            ->line('Kode akan kedaluwarsa dalam ' . config('auth.two_factor_expired') . ' menit')
            ->line('Jika Anda tidak ingin untuk melakukan aksi login, abaikan pesan ini.');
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
