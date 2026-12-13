<?php

namespace App\Support;

/** Default heading, intro and background image of each main page. Admins can override them. */
class Headers
{
    public const DEFAULTS = [
        'about' => ['About Us', 'A growing, community focused organisation in Malawi.', 'images/art/header-about.svg'],
        'about-our-story' => ['Our Story', 'How Chiyanjano started and where we are today.', 'images/art/header-about.svg'],
        'about-vision-and-mission' => ['Vision, Mission and Goals', 'What we are working towards and how we intend to get there.', 'images/art/header-about.svg'],
        'about-values' => ['Our Values', 'The values that guide our ways of working.', 'images/art/header-about.svg'],
        'about-who-we-work-with' => ['Who We Work With', 'The people and organisations we seek to work alongside.', 'images/art/header-about.svg'],
        'about-team' => ['Our Team', 'The people building Chiyanjano.', 'images/art/header-about.svg'],
        'our-work' => ['Our Work', 'The areas where we focus our energy to promote mental wellness and social wellbeing.', 'images/art/header-work.svg'],
        'programmes' => ['Programmes', 'Current and planned activities, updated as programmes become active.', 'images/art/header-programmes.svg'],
        'services' => ['Services', 'What you can register for and ask us about.', 'images/art/header-services.svg'],
        'products' => ['Products', 'Resources and items offered by Chiyanjano.', 'images/art/header-default.svg'],
        'faqs' => ['FAQs', 'Answers about Chiyanjano, support, programmes and getting involved.', 'images/art/header-default.svg'],
        'news' => ['News and Updates', 'Stories, event updates, awareness messages and announcements.', 'images/art/header-news.svg'],
        'get-involved' => ['Get Involved', 'Volunteer, collaborate, share your expertise or support the organisation.', 'images/art/header-involved.svg'],
        'contact' => ['Contact Us', 'Questions, partnership ideas or offers to help: send us a message.', 'images/art/header-contact.svg'],
        'urgent-help' => ['Get Urgent Help', 'You do not have to face this alone. These services can help now.', 'images/art/header-help.svg'],
    ];
}
