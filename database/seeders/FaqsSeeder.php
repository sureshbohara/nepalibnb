<?php

namespace Database\Seeders;

use App\Models\Faqs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FaqsSeeder extends Seeder
{
   
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Faqs::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $faqs = [
            [
                'question' => 'What types of accommodations does Nepali BNB offer?',
                'answer' => 'Nepali BNB offers a variety of vacation rentals, including homestays, guest houses, apartments, and unique stays like eco-lodges and mountain cabins in Kathmandu, Pokhara, Chitwan, and other popular Nepal destinations.',
                'status' => true,
                'display_on' => 'homepage,booking',
                'order_level' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'How can I book a vacation rental on Nepali BNB?',
                'answer' => 'Browse our listings on the Nepali BNB website or app, select your preferred accommodation, check availability, and complete the booking securely with our payment system. You’ll need to log in or create an account to finalize your reservation.',
                'status' => true,
                'display_on' => 'booking',
                'order_level' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'How do I create an account or log in to Nepali BNB?',
                'answer' => 'Click "Sign Up" or "Log In" on our website or app. You can register using your email, phone number, or social media accounts. Follow the prompts to verify your identity and set up your profile.',
                'status' => true,
                'display_on' => 'login,register',
                'order_level' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'What’s the difference between a guest and a host on Nepali BNB?',
                'answer' => 'Guests book accommodations for travel or stays, while hosts list and manage properties for guests to rent. Guests enjoy unique stays, and hosts earn income by sharing their spaces.',
                'status' => true,
                'display_on' => 'homepage,host',
                'order_level' => 4,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'How can I become a host on Nepali BNB?',
                'answer' => 'To become a host, sign up or log in, go to the "Become a Host" section, and follow the steps to list your property. You’ll need to provide details about your space, upload photos, set pricing, and complete our host verification process.',
                'status' => true,
                'display_on' => 'host',
                'order_level' => 5,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'Can I switch from being a guest to a host on Nepali BNB?',
                'answer' => 'Yes! If you’re a guest, you can easily become a host by visiting the "Become a Host" section in your account. Complete the property listing process and verification to start hosting.',
                'status' => true,
                'display_on' => 'host,profile',
                'order_level' => 6,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'Are Nepali BNB hosts verified?',
                'answer' => 'Yes, all hosts undergo a verification process, including identity checks and property validation, to ensure a safe and trustworthy experience for guests.',
                'status' => true,
                'display_on' => 'booking,host',
                'order_level' => 7,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'What is the cancellation policy for bookings?',
                'answer' => 'Cancellation policies vary by property and are set by the host. You can view the specific policy on each listing’s page before booking. Contact our support team for further assistance.',
                'status' => true,
                'display_on' => 'booking',
                'order_level' => 8,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'Can I get local travel recommendations for my stay in Nepal?',
                'answer' => 'Absolutely! Our hosts and customer support team can provide personalized recommendations for local attractions, dining, and activities in Nepal to enhance your experience.',
                'status' => true,
                'display_on' => 'homepage,booking',
                'order_level' => 9,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'How does Nepali BNB ensure guest safety?',
                'answer' => 'We prioritize safety with verified hosts, secure payment systems, and 24/7 customer support. Guests can also read reviews and communicate with hosts before booking.',
                'status' => true,
                'display_on' => 'homepage,booking',
                'order_level' => 10,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        try {
            Faqs::insert($faqs);
            $this->command->info('FAQs seeded successfully!');
        } catch (\Exception $e) {
            $this->command->error('Failed to seed FAQs: ' . $e->getMessage());
        }
    }
}