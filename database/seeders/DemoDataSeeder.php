<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\PostCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Company Settings
        CompanySetting::create([
            'company_name' => 'Blue Sky Parachute',
            'about_us' => 'Blue Sky Parachute is your premier skydiving and parachuting company, offering unforgettable aerial experiences with the highest safety standards.',
            'email' => 'info@blueskyparachute.com',
            'phone' => '+1 (555) SKY-DIVE',
            'address' => '123 Aviation Drive, Sky City, SC 12345',
            'facebook_url' => 'https://facebook.com/blueskyparachute',
            'instagram_url' => 'https://instagram.com/blueskyparachute',
            'twitter_url' => 'https://twitter.com/blueskyparachute',
            'youtube_url' => 'https://youtube.com/@blueskyparachute',
            'whatsapp_number' => '+1-555-SKY-DIVE',
            'business_hours' => 'Monday - Sunday: 8:00 AM - 6:00 PM',
            'meta_description' => 'Experience the thrill of skydiving with Blue Sky Parachute - Safe, Professional, Unforgettable',
            'meta_keywords' => 'skydiving, parachuting, tandem jump, solo jump, aerial experience, adventure sports',
        ]);

        // Service Categories
        $tandemCategory = ServiceCategory::create([
            'name' => 'Tandem Jumps',
            'slug' => 'tandem-jumps',
            'description' => 'Perfect for first-time jumpers - jump with an experienced instructor',
            'is_active' => true,
            'order' => 1,
        ]);

        $soloCategory = ServiceCategory::create([
            'name' => 'Solo Jumps',
            'slug' => 'solo-jumps',
            'description' => 'For experienced skydivers',
            'is_active' => true,
            'order' => 2,
        ]);

        // Services
        Service::create([
            'service_category_id' => $tandemCategory->id,
            'name' => 'Tandem Skydive Experience',
            'slug' => 'tandem-skydive-experience',
            'description' => 'Jump from 13,000 feet with a certified instructor',
            'long_description' => 'Experience the ultimate thrill with our tandem skydive package. You\'ll be securely attached to a certified instructor throughout the entire jump. After a brief training session, you\'ll board our aircraft and ascend to 13,000 feet. The freefall lasts approximately 60 seconds before your instructor deploys the parachute for a peaceful 5-minute canopy ride back to earth.',
            'price' => 299.00,
            'duration' => '3-4 hours (30 minutes in air)',
            'is_published' => true,
            'is_featured' => true,
            'meta_title' => 'Tandem Skydive Experience - Blue Sky Parachute',
            'meta_description' => 'Experience the thrill of skydiving with our tandem jump package. Safe, professional, and unforgettable.',
            'order' => 1,
        ]);

        Service::create([
            'service_category_id' => $tandemCategory->id,
            'name' => 'Sunset Tandem Jump',
            'slug' => 'sunset-tandem-jump',
            'description' => 'Jump during golden hour for breathtaking views',
            'long_description' => 'Make your skydiving experience even more memorable with our sunset tandem jump. Experience all the thrills of our standard tandem jump, but timed perfectly to coincide with the stunning golden hour, providing you with spectacular views and unforgettable photo opportunities.',
            'price' => 399.00,
            'duration' => '3-4 hours',
            'is_published' => true,
            'is_featured' => true,
            'order' => 2,
        ]);

        Service::create([
            'service_category_id' => $soloCategory->id,
            'name' => 'Accelerated Freefall Course',
            'slug' => 'accelerated-freefall-course',
            'description' => 'Complete solo skydiving certification program',
            'long_description' => 'Our comprehensive AFF (Accelerated Freefall) course will take you from complete beginner to certified solo skydiver. The program includes ground school training, 7 progressive jumps with instructors, and culminates in your first solo jump.',
            'price' => 1899.00,
            'duration' => '1-2 weeks',
            'is_published' => true,
            'is_featured' => false,
            'order' => 3,
        ]);

        // Team Members
        TeamMember::create([
            'name' => 'John "Sky" Anderson',
            'position' => 'Chief Instructor',
            'bio' => 'With over 15,000 jumps and 25 years of experience, John leads our instruction team and ensures every jump meets our highest safety standards.',
            'email' => 'john@blueskyparachute.com',
            'phone' => '+1 (555) 123-4567',
            'is_active' => true,
            'order' => 1,
        ]);

        TeamMember::create([
            'name' => 'Sarah Martinez',
            'position' => 'Senior Tandem Instructor',
            'bio' => 'Sarah has completed over 8,000 tandem jumps and specializes in making first-time jumpers feel comfortable and safe.',
            'email' => 'sarah@blueskyparachute.com',
            'phone' => '+1 (555) 123-4568',
            'is_active' => true,
            'order' => 2,
        ]);

        TeamMember::create([
            'name' => 'Mike "Hawk" Thompson',
            'position' => 'AFF Instructor',
            'bio' => 'Mike is our lead AFF instructor with 12 years of teaching experience and over 10,000 jumps.',
            'email' => 'mike@blueskyparachute.com',
            'is_active' => true,
            'order' => 3,
        ]);

        // Testimonials
        Testimonial::create([
            'customer_name' => 'Emily Johnson',
            'customer_position' => 'Adventure Enthusiast',
            'content' => 'Absolutely incredible experience! The staff was professional, friendly, and made me feel completely safe. The tandem jump with Sarah was the highlight of my year. Highly recommend Blue Sky Parachute!',
            'rating' => 5,
            'is_published' => true,
            'is_featured' => true,
            'order' => 1,
        ]);

        Testimonial::create([
            'customer_name' => 'David Chen',
            'customer_position' => 'Software Engineer',
            'content' => 'I was nervous at first, but John and his team made everything so easy. The training was thorough, and the jump itself was beyond words. This is a must-do experience!',
            'rating' => 5,
            'is_published' => true,
            'is_featured' => true,
            'order' => 2,
        ]);

        Testimonial::create([
            'customer_name' => 'Lisa Rodriguez',
            'customer_position' => 'Marketing Manager',
            'content' => 'Best birthday present ever! The sunset jump was magical. The views were stunning and the whole experience was professionally organized. Can\'t wait to come back!',
            'rating' => 5,
            'is_published' => true,
            'is_featured' => false,
            'order' => 3,
        ]);

        // Post Category
        $newsCategory = PostCategory::create([
            'name' => 'Company News',
            'slug' => 'company-news',
            'description' => 'Latest updates from Blue Sky Parachute',
            'is_active' => true,
            'order' => 1,
        ]);

        // FAQ Categories and FAQs
        $generalCategory = FaqCategory::create([
            'name' => 'General Questions',
            'slug' => 'general-questions',
            'description' => 'Common questions about skydiving',
            'is_active' => true,
            'order' => 1,
        ]);

        Faq::create([
            'faq_category_id' => $generalCategory->id,
            'question' => 'How safe is skydiving?',
            'answer' => 'Skydiving is an extremely safe sport when conducted with proper equipment and trained professionals. At Blue Sky Parachute, we maintain the highest safety standards with modern equipment, experienced instructors, and rigorous safety protocols. Our safety record is exemplary, and we are fully certified and insured.',
            'is_published' => true,
            'order' => 1,
        ]);

        Faq::create([
            'faq_category_id' => $generalCategory->id,
            'question' => 'What is the minimum age requirement?',
            'answer' => 'Participants must be at least 18 years old to skydive. There is no maximum age limit, but participants should be in reasonable physical health. Anyone under 18 will need parental consent.',
            'is_published' => true,
            'order' => 2,
        ]);

        Faq::create([
            'faq_category_id' => $generalCategory->id,
            'question' => 'What should I wear?',
            'answer' => 'We recommend comfortable, weather-appropriate clothing. Athletic wear or jeans with a t-shirt work great. Wear snug-fitting athletic shoes - nothing that can slip off. Avoid loose items like scarves or jewelry. We provide all necessary safety equipment including jumpsuits.',
            'is_published' => true,
            'order' => 3,
        ]);

        Faq::create([
            'faq_category_id' => $generalCategory->id,
            'question' => 'How long does the experience take?',
            'answer' => 'Plan for about 3-4 hours total. This includes check-in, training, gear up, flight time, the jump itself, and post-jump procedures. The actual freefall lasts about 60 seconds, followed by a 5-minute parachute ride.',
            'is_published' => true,
            'order' => 4,
        ]);

        $this->command->info('Demo data created successfully!');
    }
}
