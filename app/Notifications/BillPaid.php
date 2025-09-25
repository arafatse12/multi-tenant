<?php

namespace App\Notifications;

use App\Models\Bill;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BillPaid extends Notification
{
    use Queueable;

    public function __construct(public Bill $bill) {}

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Bill Paid')
            ->greeting('Hello!')
            ->line('A bill has been marked as paid.')
            ->line('Flat: '.$this->bill->flat->flat_number)
            ->line('Category: '.$this->bill->category->name)
            ->line('Month: '.$this->bill->month)
            ->line('Amount: '.$this->bill->amount)
            ->action('View Bills', url('/owner/bills'));
    }
}
