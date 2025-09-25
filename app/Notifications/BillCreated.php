<?php

namespace App\Notifications;

use App\Models\Bill;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BillCreated extends Notification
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
            ->subject('New Bill Created')
            ->greeting('Hello!')
            ->line('A new bill has been created.')
            ->line('Flat: '.$this->bill->flat->flat_number)
            ->line('Category: '.$this->bill->category->name)
            ->line('Month: '.$this->bill->month)
            ->line('Amount: '.$this->bill->amount)
            ->action('View Bills', url('/owner/bills'));
    }
}
