<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvalidDataNotification extends Notification
{
    use Queueable;

    /**
     * Data pengaturan sekolah
     *
     * @var \App\Models\SettingSchool
     */
    protected $setting_school;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($setting_school)
    {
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
            ->subject($this->setting_school->name ? $this->setting_school->name. ' - Data kamu belum sesuai!' : config('app.name') . ' - Data kamu belum sesuai!')
            ->from(config('mail.from.address'), $this->setting_school->name == null ? config('mail.from.name') : $this->setting_school->name)
            ->markdown('emails.invalid-data', [
                'data' => $notifiable,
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
