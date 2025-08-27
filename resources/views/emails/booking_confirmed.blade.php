<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Booking Confirmation</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #27ae60;
            --text-color: #2c3e50;
            --background-color: #f7f7f7;
            --card-background: #ffffff;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --border-radius: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            max-width: 600px;
            background: var(--card-background);
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin: auto;
        }

        h1 {
            color: var(--text-color);
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        p {
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .details {
            background: #f9f9f9;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            margin: 1.5rem 0;
            list-style: none;
            display: grid;
            gap: 0.75rem;
        }

        .details li {
            display: flex;
            align-items: center;
            font-size: 1rem;
        }

        .details li strong {
            min-width: 120px;
            font-weight: 600;
            color: var(--text-color);
        }

        .screenshot {
            margin: 1.5rem 0;
        }

        .screenshot img {
            max-width: 100%;
            height: auto;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            display: block;
            margin-top: 0.5rem;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary-color), #219653);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: var(--border-radius);
            text-decoration: none;
            font-weight: 600;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
            margin: 1.5rem auto;
            display: block;
            width: fit-content;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .btn:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        .footer {
            margin-top: 2rem;
            font-size: 0.85rem;
            color: #777;
            text-align: center;
        }

      
        @media (max-width: 600px) {
            .container {
                padding: 1.5rem;
            }

            h1 {
                font-size: 1.5rem;
            }

            .details li {
                flex-direction: column;
                align-items: flex-start;
            }

            .details li strong {
                min-width: auto;
                margin-bottom: 0.25rem;
            }
        }

   
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }
    </style>
</head>
<body>
    <div class="container" role="main">
        <h1>Booking Confirmation</h1>

        <p>Hi {{ $booking->user->name ?? 'Guest' }},</p>
        <p>Thank you for your booking. Below are your booking details:</p>

        <ul class="details" aria-label="Booking details">
            @if(!empty($booking->listing->title))
                <li><strong>Listing:</strong> {{ $booking->listing->title }}</li>
            @endif
            @if(!empty($booking->check_in))
                <li><strong>Check-in:</strong> {{ $booking->check_in->format('M d, Y') }}</li>
            @endif
            @if(!empty($booking->check_out))
                <li><strong>Check-out:</strong> {{ $booking->check_out->format('M d, Y') }}</li>
            @endif
            @if(isset($booking->adults))
                <li><strong>Adults:</strong> {{ $booking->adults }}</li>
            @endif
            @if(isset($booking->children))
                <li><strong>Children:</strong> {{ $booking->children }}</li>
            @endif
            @if(isset($booking->infants))
                <li><strong>Infants:</strong> {{ $booking->infants }}</li>
            @endif
            @if(isset($booking->pets))
                <li><strong>Pets:</strong> {{ $booking->pets }}</li>
            @endif
            @if(!empty($booking->status))
                <li><strong>Status:</strong> {{ ucfirst($booking->status) }}</li>
            @endif
            @if(!empty($booking->pay_status))
                <li><strong>Payment Status:</strong> {{ ucfirst($booking->pay_status) }}</li>
            @endif
        </ul>

        @if ($booking->payment_screenshot)
            <div class="screenshot">
                <strong>Payment Screenshot:</strong>
                <img src="{{ $booking->image_url }}" alt="Payment screenshot for booking confirmation" loading="lazy">
            </div>
        @endif

        <a href="{{ url('/') }}" class="btn" aria-label="Visit our website">Visit Our Website</a>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>