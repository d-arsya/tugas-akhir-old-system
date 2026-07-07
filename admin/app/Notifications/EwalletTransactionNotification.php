<?php

namespace App\Notifications;

use App\Models\SettingSchool;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EwalletTransactionNotification extends Notification
{
    use Queueable;

    protected $setting_school;
    protected $transaction;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($transaction)
    {
        $this->setting_school = SettingSchool::first();
        $this->transaction = $transaction;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $transaction_name = $this->transaction->type === 'income' ? 'Isi Saldo' : ($this->transaction->type === 'expense' ? 'Tarik Saldo' : '');

        return (new MailMessage)
            ->subject($this->setting_school->name ? $this->setting_school->name . ' - Notifikasi ' . $transaction_name : config('app.name') . ' - Notifikasi ' . $transaction_name)
            ->from(config('mail.from.address'), $this->setting_school->name === null ? config('mail.from.name') : $this->setting_school->name)
            ->theme('ewallet')
            ->markdown('emails.ewallet-transaction', [
                'setting_school' => $this->setting_school,
                'transaction' => $this->transaction,
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
