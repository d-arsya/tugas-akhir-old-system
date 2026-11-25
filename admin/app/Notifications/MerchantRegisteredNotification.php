<?php

namespace App\Notifications;

use App\Models\SettingSchool;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MerchantRegisteredNotification extends Notification
{
    use Queueable;

    protected $user;
    protected $generatedPassword;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($user = null, $generatedPassword = null)
    {
        $this->user                 = $user;
        $this->generatedPassword    = $generatedPassword;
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
            ->subject('' . $setting->name == null ? config('app.name') . ' - Anda telah didaftarkan sebagai merchant' : $setting->name . ' - Anda telah didaftarkan sebagai merchant')
            ->from(config('mail.from.address'), $setting->name == null ? config('mail.from.name') : $setting->name)
            ->markdown('emails.merchant-registered', [
                'user'              => $this->user,
                'setting_school'    => $setting,
                'generatedPassword' => $this->generatedPassword,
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
