<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'display_on' => 'footer_right',
                'name' => 'Help Center',
                'excerpt' => 'Get answers to common questions and support topics.',
                'description' => '<p>Welcome to our Help Center. Here you can find answers to frequently asked questions, booking guidelines, account help, and troubleshooting support.</p>',
                'template' => 'default',
                'feature_list' => [
                    'FAQs on bookings and listings',
                    'Guides for guests and hosts',
                    'Account and payment help'
                ],
                'faqs' => [
                    ['question' => 'How do I book a place?', 'answer' => 'Choose your listing, pick your dates, and proceed to payment.'],
                    ['question' => 'What if I need to cancel?', 'answer' => 'You can cancel from your dashboard according to the host’s cancellation policy.']
                ],
            ],
            [
                'display_on' => 'footer_right',
                'name' => 'NepaliCover',
                'excerpt' => 'Our unique identity and community-first travel coverage in Nepal.',
                'description' => '<p>NepaliCover highlights local stories, community experiences, and sustainable travel practices throughout Nepal. We’re proud to share the richness of our culture and hospitality.</p>',
                'template' => 'default',
                'feature_list' => [
                    'Local travel insights',
                    'Nepali culture and community spotlight',
                    'Eco-conscious and responsible travel'
                ],
                'faqs' => [
                    ['question' => 'What is NepaliCover?', 'answer' => 'It’s our platform to showcase local content and promote responsible tourism in Nepal.'],
                    ['question' => 'Can I contribute?', 'answer' => 'Yes! Contact us to become a storyteller or contributor.']
                ],
            ],
            [
                'display_on' => 'footer_right',
                'name' => 'Hosting Resources',
                'excerpt' => 'Everything you need to become a successful host.',
                'description' => '<p>Explore hosting tips, setup guides, pricing strategies, guest communication best practices, and more. Hosting is easier when you’re informed and supported.</p>',
                'template' => 'default',
                'feature_list' => [
                    'Hosting how-tos',
                    'Managing your listings',
                    'Dealing with guest issues'
                ],
                'faqs' => [
                    ['question' => 'How do I list my property?', 'answer' => 'Go to your dashboard, click "Add Listing", and follow the steps.'],
                    ['question' => 'How do I get paid?', 'answer' => 'Payments are processed securely and deposited to your account based on your payout schedule.']
                ],
            ],
            [
                'display_on' => 'footer_right',
                'name' => 'Community Forum',
                'excerpt' => 'Connect with other hosts and guests.',
                'description' => '<p>Join the conversation with other users in our community. Share experiences, ask for help, and make new friends.</p>',
                'template' => 'default',
                'feature_list' => [
                    'Discussion boards for hosts and guests',
                    'Local travel stories',
                    'Problem solving together'
                ],
                'faqs' => [
                    ['question' => 'Who can join the forum?', 'answer' => 'All registered users can participate.'],
                    ['question' => 'Are discussions monitored?', 'answer' => 'Yes, to ensure a respectful and inclusive space for all.']
                ],
            ],
            [
                'display_on' => 'footer_right',
                'name' => 'Responsible Hosting',
                'excerpt' => 'Our commitment to safe, sustainable, and fair hosting.',
                'description' => '<p>Responsible Hosting is about putting people first—both guests and hosts. We encourage safety, inclusiveness, and care in every booking experience.</p>',
                'template' => 'default',
                'feature_list' => [
                    'Inclusivity and anti-discrimination policy',
                    'Eco-friendly hosting tips',
                    'Safety and emergency planning'
                ],
                'faqs' => [
                    ['question' => 'What does responsible hosting mean?', 'answer' => 'It means creating safe, respectful, and environmentally friendly stays for all.'],
                    ['question' => 'Is there a code of conduct?', 'answer' => 'Yes. All hosts and guests agree to our platform’s community standards.']
                ],
            ],
            [
                'display_on' => 'footer_left',
                'name' => 'Privacy Policy',
                'excerpt' => 'How we protect and manage your personal information.',
                'description' => '<p>Our Privacy Policy outlines how we collect, use, and protect your personal data. We are committed to safeguarding your privacy and ensuring transparency in our practices.</p>',
                'template' => 'default',
                'feature_list' => [
                    'Data collection and usage',
                    'User rights and controls',
                    'Security measures for data protection'
                ],
                'faqs' => [
                    ['question' => 'What data do you collect?', 'answer' => 'We collect information such as your name, contact details, and booking preferences to provide our services.'],
                    ['question' => 'How can I manage my data?', 'answer' => 'You can access, update, or delete your data through your account settings or by contacting support.']
                ],
            ],
            [
                'display_on' => 'footer_left',
                'name' => 'Terms & Conditions',
                'excerpt' => 'The rules and guidelines for using our platform.',
                'description' => '<p>Our Terms & Conditions govern the use of our services, outlining the responsibilities of hosts, guests, and the platform to ensure a fair and safe experience for all.</p>',
                'template' => 'default',
                'feature_list' => [
                    'User responsibilities and conduct',
                    'Booking and cancellation policies',
                    'Platform usage guidelines'
                ],
                'faqs' => [
                    ['question' => 'What are the platform’s rules?', 'answer' => 'Users must adhere to our community standards, respect booking policies, and follow local laws.'],
                    ['question' => 'What happens if I violate the terms?', 'answer' => 'Violations may result in account suspension or other actions as outlined in our policies.']
                ],
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['name' => $page['name']],
                array_merge($page, [
                    'slug' => \Str::slug($page['name']),
                    'order_level' => 0,
                    'status' => true,
                    'image' => null,
                ])
            );
        }
    }
}