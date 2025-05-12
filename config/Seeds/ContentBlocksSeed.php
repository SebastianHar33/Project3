<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

class ContentBlocksSeed extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            [
                'parent' => 'global',
                'label' => 'Website Title',
                'description' => 'Shown on the home page, as well as any tabs in the users browser.',
                'slug' => 'website-title',
                'type' => 'text',
                'value' => 'ugie-cake/cakephp-content-blocks-example-app',
            ],
            [
                'parent' => 'global',
                'label' => 'Logo',
                'description' => 'Shown in the centre of the home page, and also in the top corner of all administration pages.',
                'slug' => 'logo',
                'type' => 'image',
            ],
            [
                'parent' => 'home',
                'label' => 'Copyright Message',
                'description' => 'Copyright information shown at the bottom of the home page.',
                'slug' => 'copyright-message',
                'type' => 'text',
                'value' => '(c) Copyright 2023, enter copyright owner here.',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 1 - Title',
                'description' => 'Title for the first slide',
                'slug' => 'slide1-title',
                'type' => 'text',
                'value' => 'Professional Language Support',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 1 - Description',
                'description' => 'Description text for the first slide',
                'slug' => 'slide1-description',
                'type' => 'text',
                'value' => 'Bridging communication gaps with expertise and care.',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 1 - Background Image',
                'description' => 'Background image for the first slide',
                'slug' => 'slide1-image',
                'type' => 'image',
                'value' => 'interpreter.jpg',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 2 - Title',
                'description' => 'Title for the second slide',
                'slug' => 'slide2-title',
                'type' => 'text',
                'value' => 'Contact Us',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 2 - Description',
                'description' => 'Description text for the second slide',
                'slug' => 'slide2-description',
                'type' => 'text',
                'value' => 'We\'re here to answer your questions and support your needs.',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 2 - Background Image',
                'description' => 'Background image for the second slide',
                'slug' => 'slide2-image',
                'type' => 'image',
                'value' => 'contact.jpg',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 3 - Title',
                'description' => 'Title for the third slide',
                'slug' => 'slide3-title',
                'type' => 'text',
                'value' => 'Certified NAATI Interpreter',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 3 - Description',
                'description' => 'Description text for the third slide',
                'slug' => 'slide3-description',
                'type' => 'text',
                'value' => 'Specialized in Medical, Legal, and Community settings.',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 3 - Background Image',
                'description' => 'Background image for the third slide',
                'slug' => 'slide3-image',
                'type' => 'image',
                'value' => 'images/banner-02.jpg',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 4 - Title',
                'description' => 'Title for the fourth slide',
                'slug' => 'slide4-title',
                'type' => 'text',
                'value' => 'Available Across Australia',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 4 - Description',
                'description' => 'Description text for the fourth slide',
                'slug' => 'slide4-description',
                'type' => 'text',
                'value' => 'Phone, Video, and On-site appointments tailored to you.',
            ],
            [
                'parent' => 'landing-banner',
                'label' => 'Slider 4 - Background Image',
                'description' => 'Background image for the fourth slide',
                'slug' => 'slide4-image',
                'type' => 'image',
                'value' => 'images/banner-03.jpg',
            ],

            // About Me Section
            [
                'parent' => 'landing-about',
                'label' => 'About Me - Title',
                'description' => 'Title for the About Me section',
                'slug' => 'about-title',
                'type' => 'text',
                'value' => 'Spanish Interpreter & Translator',
            ],
            [
                'parent' => 'landing-about',
                'label' => 'About Me - Image',
                'description' => 'Profile photo',
                'slug' => 'about-image',
                'type' => 'image',
                'value' => 'profile.jpg',
            ],
            [
                'parent' => 'landing-about',
                'label' => 'About Me - Description',
                'description' => 'Detailed introduction about me',
                'slug' => 'about-description',
                'type' => 'html',
                'value' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin at pellentesque turpis, ac euismod arcu. Nulla laoreet mollis ornare. In risus orci, blandit vitae tristique non, euismod sit amet arcu. Aliquam malesuada laoreet nibh a ultrices. Cras auctor turpis ac velit bibendum, at dictum elit commodo. Curabitur pretium efficitur volutpat. Nunc laoreet mi eu justo sagittis viverra. Mauris eleifend mauris id lectus consectetur, eget malesuada enim bibendum. Nunc scelerisque eget ligula ac varius. Donec at semper neque, et laoreet ex. Sed at laoreet velit, non porta dolor. Nunc pharetra ex et vehicula condimentum. Pellentesque tristique vel felis cursus blandit. Phasellus sollicitudin mi sed augue sodales suscipit.</p>',
            ],
            [
                'parent' => 'landing-about',
                'label' => 'About Me - Features List',
                'description' => 'List of features in the About Me section',
                'slug' => 'about-features',
                'type' => 'html',
                'value' => '<li>Lorem ipsum dolor sit amet</li><li>Lorem ipsum dolor sit amet</li><li>Lorem ipsum dolor sit amet</li>',
            ],

            // Services Section
            [
                'parent' => 'landing-services',
                'label' => 'Services - Title',
                'description' => 'Main title for the Services section',
                'slug' => 'services-title',
                'type' => 'text',
                'value' => 'Language Support Tailored for You',
            ],
            [
                'parent' => 'landing-services',
                'label' => 'Service 1 - Title',
                'description' => 'Title for the first service',
                'slug' => 'service1-title',
                'type' => 'text',
                'value' => 'Lorem ipsum dolor sit amet',
            ],
            [
                'parent' => 'landing-services',
                'label' => 'Service 1 - Description',
                'description' => 'Description for the first service',
                'slug' => 'service1-description',
                'type' => 'text',
                'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
            ],
            [
                'parent' => 'landing-services',
                'label' => 'Service 2 - Title',
                'description' => 'Title for the second service',
                'slug' => 'service2-title',
                'type' => 'text',
                'value' => 'Lorem ipsum dolor sit amet',
            ],
            [
                'parent' => 'landing-services',
                'label' => 'Service 2 - Description',
                'description' => 'Description for the second service',
                'slug' => 'service2-description',
                'type' => 'text',
                'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
            ],
            [
                'parent' => 'landing-services',
                'label' => 'Service 3 - Title',
                'description' => 'Title for the third service',
                'slug' => 'service3-title',
                'type' => 'text',
                'value' => 'Lorem ipsum dolor sit amet',
            ],
            [
                'parent' => 'landing-services',
                'label' => 'Service 3 - Description',
                'description' => 'Description for the third service',
                'slug' => 'service3-description',
                'type' => 'text',
                'value' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
            ],

            // Contact Section
            [
                'parent' => 'landing-contact',
                'label' => 'Contact Us - Title',
                'description' => 'Title for the Contact Us section',
                'slug' => 'contact-title',
                'type' => 'text',
                'value' => 'Get In Touch With Us',
            ],
            [
                'parent' => 'landing-contact',
                'label' => 'Contact Us - Description',
                'description' => 'Description text for the Contact Us section',
                'slug' => 'contact-description',
                'type' => 'text',
                'value' => 'If you have any inquiries or need assistance, please feel free to reach out to us. We\'re happy to help you with interpreting services, bookings, and general questions.',
            ],
            [
                'parent' => 'landing-contact',
                'label' => 'Contact Us - Phone',
                'description' => 'Contact phone number',
                'slug' => 'contact-phone',
                'type' => 'text',
                'value' => '010-020-0340',
            ],
            [
                'parent' => 'landing-contact',
                'label' => 'Contact Us - Email',
                'description' => 'Contact email address',
                'slug' => 'contact-email',
                'type' => 'text',
                'value' => 'info@villa.co',
            ],
        ];

        $table = $this->table('content_blocks');
        $table->insert($data)->save();
    }
}
