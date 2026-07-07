<?php

namespace App\Mail;

use App\Models\SettingSchool;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EwalletTransactionMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($transaction)
    {
        $this->setting_school = SettingSchool::first();
        $this->transaction = $transaction;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $transaction = $this->transaction;
        $subjectName = $transaction->type === 'income' ? 'Isi Saldo' : ($transaction->type === 'expense' ? 'Tarik Saldo' : '');

        return $this
                ->markdown('emails.ewallet-transaction', compact('transaction'))
                ->subject($this->setting_school->name ? $this->setting_school->name . ' - Notifikasi ' . $subjectName : config('app.name') . ' - Notifikasi ' . $subjectName)
                ->from(config('mail.from.address'), $this->setting_school->name === null ? config('mail.from.name') : $this->setting_school->name);
    }
}
