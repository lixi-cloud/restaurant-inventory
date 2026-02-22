<?php

namespace App\Notifications;

use App\Models\Ingredient;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\VonageMessage;

class LowStockAlert extends Notification
{
    use Queueable;

    protected $ingredient;

    public function __construct(Ingredient $ingredient)
    {
        $this->ingredient = $ingredient;
    }

    public function via($notifiable)
    {
        return ['mail', 'database', 'vonage'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('⚠️ Low Stock Alert: ' . $this->ingredient->name)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('The stock for **' . $this->ingredient->name . '** is running low.')
            ->line('Current Stock: ' . $this->ingredient->current_stock . ' ' . $this->ingredient->unit)
            ->line('Minimum Stock: ' . $this->ingredient->minimum_stock . ' ' . $this->ingredient->unit)
            ->action('View Ingredient', url('/ingredients/' . $this->ingredient->id))
            ->line('Please restock soon to avoid running out!');
    }

    public function toVonage($notifiable)
    {
        return (new VonageMessage)
            ->content('Low Stock Alert: ' . $this->ingredient->name . ' - Current: ' . $this->ingredient->current_stock . ' ' . $this->ingredient->unit);
    }
}