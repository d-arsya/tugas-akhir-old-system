<?php

namespace App\Notifications;

use App\Models\EwalletTransaction;
use App\Models\SettingSchool;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SuccessfulTransactionNotification extends Notification
{
    use Queueable;

    protected EwalletTransaction $ewalletTransaction;

    protected SettingSchool $setting_school;

    protected String $subject;

    /**
     * Create a new notification instance.
     */
    public function __construct(EwalletTransaction $ewalletTransaction, string $subject)
    {
        $this->ewalletTransaction = $ewalletTransaction;
        $this->setting_school = SettingSchool::first();
        $this->subject = $subject;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $transaction_name = $this->subject == 'merchant' ? 'Penjualan Berhasil' : ($this->subject == 'student' ? 'Pembelian Berhasil' : 'Notifikasi Jual Beli');

        return (new MailMessage)
            ->subject($this->setting_school->name ? $this->setting_school->name.' - Notifikasi '.$transaction_name : config('app.name').' - Notifikasi '.$transaction_name)
            ->from(config('mail.from.address'), $this->setting_school->name === null ? config('mail.from.name') : $this->setting_school->name)
            ->theme('ewallet')
            ->markdown('emails.ewallet-transaction', [
                'transaction_name' => $transaction_name,
                'subject' => $this->subject,
                'setting_school' => $this->setting_school,
                'transaction' => $this->ewalletTransaction,
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
