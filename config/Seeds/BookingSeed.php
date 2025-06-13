<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

class BookingSeed extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            [
                'parent' => 'interpretation-booking',
                'label' => 'Booking Page - Heading',
                'description' => 'Main heading for the Interpreter Booking Request page',
                'slug' => 'booking-heading',
                'type' => 'text',
                'value' => 'Interpreter Booking Request',
            ],
            [
                'parent' => 'interpretation-booking',
                'label' => 'Booking Page - Subheading',
                'description' => 'Subheading displayed under the main title',
                'slug' => 'booking-subheading',
                'type' => 'text',
                'value' => 'Please fill in the details and we\'ll get back to you.',
            ],
            [
                'parent' => 'interpretation-booking',
                'label' => 'Booking Page - Contact Text',
                'description' => 'Text prompting the user to contact via the form',
                'slug' => 'booking-contact-text',
                'type' => 'html',
                'value' => 'If you have any questions, feel free to contact us via the <a href="{{contact-link}}">contact form here</a>.',
            ],
            [
                'parent' => 'translation-booking',
                'label' => 'Translation Page - Heading',
                'description' => 'Main heading for the translation request form',
                'slug' => 'translation-heading',
                'type' => 'text',
                'value' => 'Translation Service Request',
            ],
            [
                'parent' => 'translation-booking',
                'label' => 'Translation Page - Subheading',
                'description' => 'Description below the heading',
                'slug' => 'translation-subheading',
                'type' => 'text',
                'value' => 'Please upload the documents you need translated and specify any deadlines.',
            ],
            [
                'parent' => 'translation-booking',
                'label' => 'Translation Page - Contact Help Text',
                'description' => 'HTML for contact message under the subheading',
                'slug' => 'translation-contact-text',
                'type' => 'html',
                'value' => 'If you have any questions, feel free to contact us via the <a href="{{contact-link}}">contact form here</a>.',
            ],
        ];

        $table = $this->table('content_blocks');
        $table->insert($data)->save();
    }
}
