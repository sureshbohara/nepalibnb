<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingConfirmed extends Mailable
{
    use SerializesModels;

    public $booking;

    public function __construct(Booking $booking){
        $this->booking = $booking;
    }

    public function build(){
        $email = $this->subject('Your Booking Confirmation')
                      ->view('emails.booking_confirmed_custom');
        if ($this->booking->payment_screenshot) {
            $pathToFile = storage_path('app/public/' . $this->booking->payment_screenshot);
            if (file_exists($pathToFile)) {
                $email->attach($pathToFile, [
                    'as' => 'payment_screenshot.' . pathinfo($pathToFile, PATHINFO_EXTENSION),
                    'mime' => mime_content_type($pathToFile),
                ]);
            }
        }

        return $email;
    }
}
