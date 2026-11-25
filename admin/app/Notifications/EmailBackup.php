<?php

namespace App\Notifications;

use App\Models\SettingSchool;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class EmailBackup extends Notification
{
    use Queueable;

    /**
     * Data sekolah
     *
     * @var mixed
     */
    public $setting_school;

    /**
     * File DB yang di backup
     *
     * @var mixed
     */
    public $attachment;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($attachment)
    {
        $this->setting_school = SettingSchool::first();
        $this->attachment = $attachment;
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
                    ->subject(''. $setting->name == null ? config('app.name') . ' - Database Backup' : $setting->name .' - Database Backup')
                    ->from(config('mail.from.address'), $setting->name == null ? config('mail.from.name') : $setting->name)
                    ->markdown('emails.database-backup', [
                        'setting_school' => $this->setting_school
                    ])
                    ->attach($this->attachment);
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
