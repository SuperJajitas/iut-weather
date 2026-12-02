<?php

namespace App\Notifications;

use App\Exports\ForecastExport;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class DailyForecastNotification extends Notification
{
    use Queueable;

    public function __construct(
        private string $city,
        private array $forecast
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $csv = Excel::raw(
            new ForecastExport($this->forecast),
            \Maatwebsite\Excel\Excel::CSV
        );

        $filename = 'forecast-' . Str::slug($this->city) . '.csv';

        return (new MailMessage)
            ->subject('Daily weather forecast - ' . $this->city)
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Here is your daily weather forecast for ' . $this->city . '.')
            ->line('You can find the forecast in the attached CSV file.')
            ->attachData($csv, $filename, [
                'mime' => 'text/csv',
            ]);
    }
}