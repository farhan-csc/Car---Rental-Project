<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingStatusChanged extends Notification
{
    use Queueable;

    public $booking;
    public $statusMessage;

    public function __construct($booking, $statusMessage)
    {
        $this->booking = $booking;
        $this->statusMessage = $statusMessage;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Update Pesanan ' . $this->booking->booking_code)
                    ->greeting('Halo Pelanggan Horizon!')
                    ->line($this->statusMessage)
                    ->line('Kode Booking: ' . $this->booking->booking_code)
                    ->line('Kendaraan: ' . $this->booking->car->name)
                    ->action('Lihat Detail Pesanan', url('/checkout/' . $this->booking->payment_token . '/success'))
                    ->line('Terima kasih telah menggunakan layanan kami!');
    }
}