<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public User $userBaru)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pamong Baru Mendaftar via Google')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Ada perangkat/pamong baru yang mendaftar menggunakan akun Google:')
            ->line('Nama  : ' . $this->userBaru->name)
            ->line('Email : ' . $this->userBaru->email)
            ->action('Buka Dashboard Lurah', route('lurah.dashboard'))
            ->line('Terima kasih.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'user_id' => $this->userBaru->id,
            'nama'    => $this->userBaru->name,
            'email'   => $this->userBaru->email,
            'pesan'   => 'Pamong baru mendaftar via Google: ' . $this->userBaru->name,
        ];
    }
}
