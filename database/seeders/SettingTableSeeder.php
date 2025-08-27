<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('settings')->insert([
            'system_name' => 'Nepali BNB',
            'email' => 'contact@nepalibnb.com',
            'extra_email' => 'support@nepalibnb.com',
            'phone' => '+977-1-1234567',
            'extra_phone' => '+977-1-7654321',
            'address' => 'Kathmandu, Nepal',
            'opening_hr' => 'Mon-Sun 8:00 AM - 8:00 PM',
            'work_hours' => '12 hours/day',
            'footer_copyright' => '© 2025 Nepali BNB. All rights reserved.',
            'facebook' => 'https://facebook.com/nepalibnb',
            'twitter' => 'https://twitter.com/nepalibnb',
            'linkedin' => 'https://linkedin.com/company/nepalibnb',
            'instagram' => 'https://instagram.com/nepalibnb',
            'youtube' => 'https://youtube.com/@nepalibnb',
            'tiktok' => 'https://tiktok.com/@nepalibnb',
            'yelp' => 'https://yelp.com/biz/nepalibnb',
            'favicon' => asset('default/favicon.ico'),
            'logo' => asset('default/logo.png'),
            'loader' => '',
            'footer_gateway_img' => '',
            'bg_image' => asset('default/background.jpg'),
            'breadcrumb' => '',
            'image1' => '',
            'image2' => '',
            'image3' => '',
            'meta_author' => 'Nepali BNB Team',
            'meta_title' => 'Nepali BNB | Vacation Rentals & Homestays in Nepal',
            'meta_keywords' => 'vacation rentals Nepal, homestays Kathmandu, guest houses Pokhara, Nepali BNB, affordable lodging Nepal, travel Nepal, book vacation home',
            'meta_description' => 'Discover the best vacation rentals, homestays, and guest houses in Nepal with Nepali BNB. Book your perfect stay in Kathmandu, Pokhara, and beyond!',
            'info1' => 'Explore unique homestays across Nepal for an authentic travel experience.',
            'info2' => 'Book affordable and cozy guest houses in top destinations like Pokhara and Kathmandu.',
            'info3' => 'Enjoy seamless booking with verified hosts and secure payments.',
            'info4' => 'Connect with local culture through our curated stays.',
            'title1' => 'Discover Homestays',
            'title2' => 'Affordable Guest Houses',
            'title3' => 'Secure Booking',
            'title4' => 'Local Experiences',
            'title5' => 'Travel Tips',
            'title6' => 'Top Destinations',
            'title7' => 'Host with Us',
            'title8' => 'Customer Support',
            'sub_title1' => 'Authentic Stays in Nepal',
            'sub_title2' => 'Comfort at Budget Prices',
            'sub_title3' => 'Book with Confidence',
            'sub_title4' => 'Immerse in Local Culture',
            'sub_title5' => 'Plan Your Perfect Trip',
            'sub_title6' => 'Kathmandu, Pokhara & More',
            'sub_title7' => 'Earn by Hosting',
            'sub_title8' => '24/7 Assistance',
            'is_section1' => 1,
            'is_section2' => 1,
            'is_section3' => 1,
            'is_section4' => 1,
            'is_section5' => 1,
            'is_section6' => 1,
            'is_section7' => 1,
            'is_section8' => 1,
            'mail_transport' => 'smtp',
            'mail_host' => 'smtp.nepalibnb.com',
            'mail_port' => '587',
            'mail_username' => 'no-reply@nepalibnb.com',
            'mail_password' => 'password', 
            'mail_encryption' => 'tls',
            'mail_from' => 'no-reply@nepalibnb.com',
            'mail_from_name' => 'Nepali BNB',
            'smtp_check' => 1,
            'recaptcha_site_key' => 'your-recaptcha-site-key', 
            'recaptcha_secret_key' => 'your-recaptcha-secret-key',
            'is_recaptcha' => 0,
            'google_analytic_id' => 'UA-XXXXX-Y',
            'facebook_analytic_id' => 'FB-XXXXX-Y',
            'facebook_client_id' => 'facebook-client-id', 
            'facebook_client_secret' => 'facebook-client-secret',
            'facebook_redirect' => 'https://nepalibnb.com/auth/facebook/callback',
            'is_facebook' => 1,
            'google_client_id' => 'google-client-id', 
            'google_client_secret' => 'google-client-secret',
            'google_redirect' => 'https://nepalibnb.com/auth/google/callback',
            'is_google' => 0,
            'custom_css' => 'body { background-color: #f8f9fa; }',
            'custom_js_header' => 'console.log("Header JS loaded");',
            'custom_js_body' => 'console.log("Body JS loaded");',
            'custom_js_footer' => 'console.log("Footer JS loaded");',
            'custom_html_header' => '<meta name="custom" content="header">',
            'custom_html_body' => '<div>Custom Body HTML</div>',
            'custom_html_footer' => '<div>Custom Footer HTML</div>',
            'process_title' => 'How It Works',
            'process_sub_title' => 'Book Your Stay in 3 Easy Steps',
            'process_item' => json_encode([
                [
                    'icon' => '<i class="fas fa-search"></i>',
                    'title' => 'Search for Stays',
                    'content' => 'Browse a wide range of vacation rentals, homestays, and guest houses in Nepal.'
                ],
                [
                    'icon' => '<i class="fas fa-home"></i>',
                    'title' => 'Choose Your Homestay',
                    'content' => 'Select the perfect stay in Kathmandu, Pokhara, or other top destinations.'
                ],
                [
                    'icon' => '<i class="fas fa-check-circle"></i>',
                    'title' => 'Book & Confirm',
                    'content' => 'Securely book your stay with verified hosts and instant confirmation.'
                ]
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}