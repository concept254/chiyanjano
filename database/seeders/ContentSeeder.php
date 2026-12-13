<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FocusArea;
use App\Models\Helpline;
use App\Models\Page;
use App\Support\Headers;
use App\Models\Post;
use App\Models\Programme;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Slide;
use Illuminate\Database\Seeder;

/**
 * Go-live content taken from the organisation profile. Safe to run again:
 * existing records (and any edits made in the admin) are never overwritten.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->slides();
        $this->focusAreas();
        $this->programmes();
        $this->services();
        $this->faqs();
        $this->helplines();
        $this->posts();
        $this->pages();
    }

    private function settings(): void
    {
        $values = [
            'site_name' => 'Chiyanjano Social and Mental Wellness',
            'tagline' => 'A place to breathe, heal and grow.',
            'about_short' => 'Chiyanjano Social and Mental Wellness is a growing organisation in Malawi committed to promoting mental wellness and social wellbeing. Through awareness, peer support, youth empowerment, community outreach and inclusive initiatives, we want to help create spaces where people feel safe, seen and supported.',
            'country' => 'Malawi',
            'registration_note' => 'Formal registration and governance arrangements are currently being developed.',
            // Left empty on purpose until the organisation confirms them. Empty values are not shown.
            'email' => null, 'phone' => null, 'whatsapp' => null, 'address' => null, 'office_hours' => null,
            'facebook' => null, 'instagram' => null, 'tiktok' => null, 'linkedin' => null, 'x_url' => null,
            // Centre of Malawi, country view.
            'map_lat' => '-13.25', 'map_lng' => '34.30', 'map_span' => '4',
        ];
        foreach ($values as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    private function slides(): void
    {
        $slides = [
            ['A place to breathe, heal and grow', 'Everyone deserves a space where they can feel safe, seen and supported. That belief is where Chiyanjano began.', 'Register for support', '/register', 'About Chiyanjano', '/about', 'images/art/hero-breathe.svg'],
            ['Open conversations about mental wellness', 'We want talking about mental health to be welcoming, accessible and free of stigma, especially for young people and communities.', 'Explore our work', '/our-work', 'Our programmes', '/programmes', 'images/art/hero-together.svg'],
            ['Grow this work with us', 'Volunteers, schools, professionals, businesses and partners all have a part to play in a healthier, more connected Malawi.', 'Get involved', '/get-involved', 'Contact us', '/contact', 'images/art/hero-grow.svg'],
        ];
        foreach ($slides as $i => [$heading, $sub, $pl, $pu, $sl, $su, $image]) {
            Slide::firstOrCreate(['heading' => $heading], [
                'subheading' => $sub, 'primary_label' => $pl, 'primary_url' => $pu,
                'secondary_label' => $sl, 'secondary_url' => $su, 'image' => $image, 'sort' => $i + 1,
            ]);
        }
    }

    private function focusAreas(): void
    {
        $rows = [
            ['mental-wellness-awareness', 'Mental wellness awareness', 'megaphone', 'awareness',
                'Sharing clear, accessible information and encouraging open, stigma-free conversations about mental health.',
                "Understanding is where support often begins. We aim to share information about mental health and mental wellness in plain, respectful language that people can use.\n\n## What this looks like\n\n- Accessible awareness and education\n- Conversations that challenge stigma\n- Information about where to seek further help\n\n## Why it matters\n\nWhen people understand mental wellness, they are better able to notice when they or someone close to them may need support, and to ask for it without shame."],
            ['peer-support', 'Peer support and safe conversations', 'messages-square', 'peer-support',
                'Creating respectful spaces where people can listen to one another, feel less alone and learn where to seek further help.',
                "A good conversation can help someone feel less alone. We want to create spaces where people can share and listen with care.\n\n## Principles for safe conversations\n\n- Respect and listen without judgement\n- Share only what you are comfortable sharing\n- Keep what others say private, except where someone's safety is at risk\n- Know where to turn for professional help\n\nPeer support is not a replacement for professional mental health assessment, treatment or emergency support."],
            ['youth-empowerment', 'Youth empowerment', 'sprout', 'youth',
                'Supporting young people through life skills, leadership, confidence-building and personal development.',
                "Young people are at the heart of why Chiyanjano exists. We aim to offer opportunities that help them grow in confidence and capability.\n\n## Areas of growth\n\n- Life skills\n- Leadership\n- Confidence-building\n- Personal development"],
            ['community-outreach', 'Community outreach and social wellbeing', 'users', 'community',
                'Engaging communities, understanding local needs and promoting connection, inclusion and wellbeing.',
                "Outreach starts with listening. We want to understand what communities need before deciding how best to respond.\n\n## How we approach outreach\n\n- Listening activities and community engagement\n- Awareness sessions\n- Mapping local support needs\n- Connecting people with relevant information and services"],
            ['workplace-wellness', 'Workplace wellness', 'briefcase', 'workplace',
                'Encouraging healthier workplaces through awareness, supportive practices and conversations about wellbeing.',
                "People spend much of their lives at work. We encourage workplaces and organisations to make room for wellbeing.\n\n## What we encourage\n\n- Awareness of mental wellness at work\n- Practical, supportive practices\n- Open conversations about wellbeing"],
            ['inclusive-education', 'Inclusive education awareness', 'graduation-cap', 'education',
                'Promoting understanding, inclusion and supportive learning environments for people with different needs and experiences.',
                "Every learner deserves to feel that they belong. We promote understanding of different needs and experiences in learning environments.\n\n## Our interest\n\n- Understanding and inclusion\n- Supportive learning environments\n- Working alongside schools, colleges, universities and families"],
        ];
        foreach ($rows as $i => [$slug, $title, $icon, $art, $summary, $body]) {
            FocusArea::firstOrCreate(['slug' => $slug], compact('title', 'icon', 'summary', 'body') + ['image' => "images/art/{$art}.svg", 'sort' => $i + 1]);
        }
    }

    private function programmes(): void
    {
        $note = "\n\n## Where this programme stands\n\nThis programme is being developed. Activities will be prioritised according to our capacity, community needs, available resources and appropriate safeguarding arrangements. Subscribe to our updates to hear when it becomes active.";
        $rows = [
            ['safe-conversations-for-youth', 'Safe Conversations for Youth', 'message-circle-heart', 'peer-support', 'Facilitated awareness and peer-support conversations in youth spaces.', "Safe Conversations for Youth is planned as a facilitated space where young people can learn about mental wellness, speak openly if they wish, and listen to one another with respect."],
            ['chiyanjano-on-campus', 'Chiyanjano on Campus', 'school', 'education', 'Mental wellness awareness and supportive activities in colleges and universities.', "Chiyanjano on Campus is planned to bring awareness and supportive activities to colleges and universities, where study and life pressures can meet."],
            ['community-wellness-outreach', 'Community Wellness Outreach', 'map-pinned', 'community', 'Community engagement, listening activities, awareness sessions and mapping of support needs.', "Community Wellness Outreach is planned to listen first: engaging communities, sharing information and building a picture of the support people need."],
            ['youth-empowerment-programme', 'Youth Empowerment', 'rocket', 'youth', 'Life skills, leadership, confidence and personal development activities.', "This programme is planned to help young people build life skills, leadership and confidence through practical activities."],
            ['workplace-wellness-sessions', 'Workplace Wellness Sessions', 'building-2', 'workplace', 'Awareness and practical discussions that support healthier work environments.', "Workplace Wellness Sessions are planned to help teams talk about wellbeing and consider practical ways to support one another."],
        ];
        foreach ($rows as $i => [$slug, $title, $icon, $art, $summary, $body]) {
            Programme::firstOrCreate(['slug' => $slug], compact('title', 'icon', 'summary') + ['body' => $body.$note, 'image' => "images/art/{$art}.svg", 'status' => 'planned', 'sort' => $i + 1]);
        }
    }

    private function services(): void
    {
        $note = "\n\n## Please note\n\nWe are a growing organisation. After you send a request our team will confirm what we can offer at this stage. Our awareness and peer-support work is not a replacement for professional mental health assessment, treatment or emergency support.";
        $rows = [
            ['introductory-consultation', 'Introductory consultation', 'calendar-heart', 'peer-support', 'Individuals and families', true,
                'A first conversation to understand what you are looking for and point you to suitable information or support.',
                "Not sure where to begin? Ask for an introductory consultation. It is a chance to tell us, in as much or as little detail as you like, what you are looking for.\n\nThis is not a clinical assessment."],
            ['peer-support-conversations', 'Peer support conversations', 'hand-heart', 'community', 'Young people and adults', true,
                'Register your interest in a respectful space to share, listen and feel less alone.',
                "Peer support is about people listening to one another with care. Register your interest and we will let you know how and when you can take part."],
            ['school-and-campus-awareness', 'School and campus awareness sessions', 'school', 'education', 'Schools, colleges and universities', true,
                'Ask about mental wellness awareness activities for learners, students and staff.',
                "Schools, colleges and universities can ask about awareness and supportive activities. Tell us about your learners and what you hope to achieve."],
            ['youth-life-skills', 'Youth life skills and leadership', 'sprout', 'youth', 'Young people and youth organisations', true,
                'Express interest in activities that build life skills, leadership and confidence.',
                "Youth groups and young adults can express interest in life skills, leadership, confidence-building and personal development activities."],
            ['community-outreach-visit', 'Community outreach request', 'users', 'community', 'Community groups and leaders', true,
                'Invite us to listen to your community and share information about wellbeing.',
                "Community groups can invite us to discuss local needs, share information and explore how we might work together."],
            ['workplace-wellness-session', 'Workplace wellness session', 'briefcase', 'workplace', 'Businesses and organisations', true,
                'Ask about awareness and practical discussions for a healthier work environment.',
                "Employers and organisations can ask about awareness sessions and practical discussions on wellbeing at work."],
        ];
        foreach ($rows as $i => [$slug, $title, $icon, $art, $audience, $featured, $summary, $body]) {
            Service::firstOrCreate(['slug' => $slug], compact('title', 'icon', 'audience', 'summary') + ['body' => $body.$note, 'image' => "images/art/{$art}.svg", 'is_featured' => $featured, 'sort' => $i + 1]);
        }
    }

    private function faqs(): void
    {
        $rows = [
            ['About us', true, 'What is Chiyanjano?', 'Chiyanjano Social and Mental Wellness is a growing, community focused organisation in Malawi working to promote mental wellness, social wellbeing, peer support, youth empowerment and community connection.'],
            ['About us', false, 'When was Chiyanjano established?', 'Chiyanjano was established in March 2026.'],
            ['About us', false, 'Is Chiyanjano a registered organisation?', 'Formal registration and governance arrangements are still being developed. We will update this website as milestones are completed.'],
            ['Support', true, 'Do you provide therapy or emergency support?', 'No. Our awareness and peer-support activities are not a replacement for professional mental health assessment, treatment or emergency support. If you or someone else is in immediate danger, go to the nearest hospital or use the numbers on our Get urgent help page.'],
            ['Support', true, 'How do I register for a consultation or service?', 'Create an account, then open the confirmation link we email to you. Our team reviews each sign-up. Once yours is approved you can sign in and send a request.'],
            ['Support', true, 'Will what I share be kept private?', 'We handle personal information carefully and respect privacy. Only authorised team members can see your requests. If someone may be at risk of serious harm, we may need to involve others who can help keep them safe.'],
            ['Support', false, 'Can I register if I am under 18?', 'Online accounts are for adults aged 18 and over. If you are younger, ask a parent, guardian or trusted adult to contact us with you. You can also call the national child helpline on 116.'],
            ['Programmes', true, 'Are your programmes running now?', 'Our programmes are being developed step by step. Each programme page shows its current status, and we announce updates in News and Updates.'],
            ['Programmes', false, 'Where do you work?', 'We are based in Malawi. Our long-term goal is to help make mental health support and facilities more accessible across the country.'],
            ['Get involved', true, 'How can I volunteer or partner with you?', 'Visit the Get Involved page and send us a message telling us who you are and how you would like to help. We welcome volunteers, professionals, schools, community organisations, businesses, public institutions and donors.'],
            ['Get involved', false, 'Who do you work with?', 'Young people, families, schools and universities, community groups, mental health and social service professionals, youth organisations, businesses, public institutions, donors and other partners.'],
        ];
        foreach ($rows as $i => [$category, $featured, $question, $answer]) {
            Faq::firstOrCreate(['question' => $question], compact('answer', 'category') + ['is_featured' => $featured, 'sort' => $i + 1]);
        }
    }

    /** Public Malawi numbers, checked in December 2026 against online directories. Confirm by phone before launch. */
    private function helplines(): void
    {
        $rows = [
            ['Tithandizane National Child Helpline', '116', 'Children in distress or facing abuse. Adults can also report a concern about a child. Toll-free.'],
            ['Lifeline Malawi (ANPPCAN Malawi Chapter)', '+265 999 399 765', 'Emotional support, including for depression, anxiety, stress, grief and thoughts of suicide.'],
            ['Youth Helpline', '393', 'Information and support for young people.'],
            ['Gender-Based Violence Crisis Line', '5600', 'Help and referrals for gender-based violence.'],
            ['Drug and Substance Abuse Hotline', '6600', 'Support for people affected by alcohol or drug use, and their families.'],
            ['Police', '997 or 990', 'When someone is in immediate danger.'],
        ];
        foreach ($rows as $i => [$name, $number, $description]) {
            Helpline::firstOrCreate(['name' => $name], compact('number', 'description') + ['sort' => $i + 1]);
        }
    }

    private function posts(): void
    {
        $rows = [
            ['introducing-chiyanjano', 'Introducing Chiyanjano Social and Mental Wellness', 'Announcement', 'community',
                'A community focused organisation in Malawi, established in March 2026.',
                "Chiyanjano Social and Mental Wellness was established in March 2026. It began with a belief that everyone deserves a space where they can feel safe, seen and supported.\n\nWe want to make conversations about mental health and social wellbeing more open, welcoming and accessible, especially for young people and communities.\n\nThe intention is to build more than an awareness initiative. We are working towards becoming a supportive organisation that brings people together, encourages help-seeking, strengthens peer and community support, and connects people with appropriate information and services."],
            ['a-place-to-breathe-heal-and-grow', 'What "a place to breathe, heal and grow" means to us', 'Awareness', 'awareness',
                'Our guiding statement and the kind of environment we hope to encourage.',
                "Our guiding statement is simple: **A place to breathe, heal and grow.**\n\nIt reflects the environment we hope to encourage, where people can pause, feel heard, find support and take positive steps forward.\n\n- **Breathe:** room to pause without judgement\n- **Heal:** being listened to, and finding the way to further help\n- **Grow:** building skills, confidence and connection"],
            ['how-you-can-help-us-grow', 'How you can help Chiyanjano grow', 'Get involved', 'youth',
                'We are building our structures, programmes and partnerships, and there is room for you.',
                "Chiyanjano is being developed step by step. We are building clear structures, partnerships, programmes and practical ways of working together.\n\nYou can volunteer, collaborate, share your expertise or support the organisation. [See ways to get involved](/get-involved)."],
        ];
        foreach ($rows as $i => [$slug, $title, $category, $art, $excerpt, $body]) {
            Post::firstOrCreate(['slug' => $slug], compact('title', 'category', 'excerpt', 'body') + ['image' => "images/art/{$art}.svg", 'published_at' => now()->subMinutes($i + 1)]);
        }
    }

    private function pages(): void
    {
        $pages = [
            ['privacy', 'Privacy notice', 'How we handle the information you share with us.',
                "## What we collect\n\n- **Accounts:** your name, email address, and optionally your phone number, organisation and area of interest\n- **Requests and messages:** what you choose to write to us and how you prefer to be contacted\n- **Updates:** your email address if you subscribe\n- **Security records:** actions taken on the site, with the IP address they came from\n\n## How we use it\n\nWe use your information to review your sign-up, respond to requests and messages, send updates you asked for, and keep the website secure. We do not sell it.\n\n## Who can see it\n\nOnly authorised team members. The text of service requests and contact messages is encrypted in our database. We may share information where someone may be at risk of serious harm, or where the law requires it.\n\n## Cookies and maps\n\nWe use only the cookies needed to keep you signed in and protect forms. The contact page shows a map provided by OpenStreetMap, which receives your IP address when it loads.\n\n## Your choices\n\nYou can ask to see, correct or delete your information through our [contact page](/contact). Every subscription email includes a way to unsubscribe."],
            ['terms', 'Terms of use', 'The basics of using this website.',
                "## Information only\n\nContent on this website is for general information and awareness. It is not medical, psychological or legal advice, and it is not a replacement for professional assessment, treatment or emergency support.\n\n## Accounts\n\nAccounts are for adults aged 18 and over. Give accurate information, keep your password private and use the site respectfully. We may decline or suspend an account to keep people safe.\n\n## Requests\n\nSending a request does not guarantee a service. We will confirm what we can offer.\n\n## Changes\n\nWe update this website as our work and registration progress."],
            ['safeguarding', 'Safeguarding and confidentiality', 'Keeping people safe is part of how we work.',
                "## Our commitments\n\n- Treat every person with dignity and without judgement\n- Handle personal information carefully and respect privacy\n- Never publish personal stories or photographs without appropriate permission\n- Plan activities with appropriate safeguarding arrangements\n\n## Limits of confidentiality\n\nIf a child or adult may be at risk of serious harm, we may need to involve people or services who can help keep them safe.\n\n## Raising a concern\n\nUse our [contact page](/contact). If someone is in immediate danger, see [Get urgent help](/urgent-help)."],
        ];
        foreach ($pages as [$slug, $title, $intro, $body]) {
            Page::firstOrCreate(['slug' => $slug], ['kind' => 'legal'] + compact('title', 'intro', 'body'));
        }

        // One editable record per main page. Existing records are never overwritten.
        $bodies = [
            'about' => "Chiyanjano Social and Mental Wellness is a growing, community focused organisation in Malawi working to promote mental wellness, social wellbeing, peer support, youth empowerment and community connection.\n\nWe aim to help create communities where people feel safe to speak, seek support, learn, connect and grow.",
            'get-involved' => "Chiyanjano is being developed step by step, and the people who join now help shape it.\n\nWhile our registration is in progress, please contact us before sending any donation so we can confirm what is possible.",
        ];
        foreach (Headers::DEFAULTS as $slug => [$title, $intro]) {
            Page::firstOrCreate(['slug' => $slug], ['kind' => 'main', 'title' => $title, 'intro' => $intro, 'body' => $bodies[$slug] ?? null]);
        }
    }
}
