<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

class PrivacySeed extends AbstractSeed
{
    public function run(): void
    {
        $data = [
             // Privacy Policy Page
             [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Title',
                'description' => 'Privacy Policy page title',
                'slug' => 'title',
                'type' => 'text',
                'value' => 'Privacy Policy',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Last Updated',
                'description' => 'Privacy Policy last updated date',
                'slug' => 'last_updated',
                'type' => 'text',
                'value' => 'Effective Date: 20/05/2025',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Introduction Title',
                'description' => 'Privacy Policy introduction title',
                'slug' => 'introduction_title',
                'type' => 'text',
                'value' => 'Overview',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Introduction Content',
                'description' => 'Privacy Policy introduction content',
                'slug' => 'introduction_content',
                'type' => 'text',
                'value' => 'The Language Desk is committed to protecting your privacy and complying with the Privacy Act 1988 (Cth) and the Australian Privacy Principles (APPs). This policy outlines how we collect, use, disclose, and store your personal information when you interact with our website or engage our interpreting and translation services. By using our website or submitting your information, you consent to the practices described in this Privacy Policy.',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 2 Title',
                'description' => 'Privacy Policy section 2 title',
                'slug' => 'section2_title',
                'type' => 'text',
                'value' => 'What Information We Collect',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 2 List',
                'description' => 'Privacy Policy section 2 list items',
                'slug' => 'section2_list',
                'type' => 'text',
                'value' => '["Contact Information (name, email, phone, organisation)","Service-Related Information (booking details, preferred languages, uploaded documents)","Technical Information (IP address, browser type, pages visited, time and date of visit)"]',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 3 Title',
                'description' => 'Privacy Policy section 3 title',
                'slug' => 'section3_title',
                'type' => 'text',
                'value' => 'Why We Collect Your Information',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 3 Content',
                'description' => 'Privacy Policy section 3 content',
                'slug' => 'section3_content',
                'type' => 'text',
                'value' => 'We collect your personal information to respond to your enquiries, provide quotes, deliver interpreting and translation services, process booking requests, communicate about your project, improve our website and services, and comply with legal and regulatory obligations.',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 4 Title',
                'description' => 'Privacy Policy section 4 title',
                'slug' => 'section4_title',
                'type' => 'text',
                'value' => 'How We Store and Protect Your Information',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 4 Content',
                'description' => 'Privacy Policy section 4 content',
                'slug' => 'section4_content',
                'type' => 'text',
                'value' => 'We take reasonable steps to protect your personal information from misuse, interference, loss, and unauthorised access or disclosure. Electronic files are stored in secure, access-controlled cloud storage. Physical documents (if received) are securely stored and either returned or destroyed when no longer needed. All third-party services we use are selected with privacy and security in mind.',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 5 Title',
                'description' => 'Privacy Policy section 5 title',
                'slug' => 'section5_title',
                'type' => 'text',
                'value' => 'Disclosure of Personal Information',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 5 Content',
                'description' => 'Privacy Policy section 5 content',
                'slug' => 'section5_content',
                'type' => 'text',
                'value' => 'We do not sell your personal information. We may disclose it to trusted interpreters or translators (bound by confidentiality agreements), technology providers for business operations, and legal or regulatory authorities when required by law. If we need to share your information with overseas contractors, we ensure they are bound by equivalent privacy obligations.',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 6 Title',
                'description' => 'Privacy Policy section 6 title',
                'slug' => 'section6_title',
                'type' => 'text',
                'value' => 'Data Retention and Your Rights',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 6 Content',
                'description' => 'Privacy Policy section 6 content',
                'slug' => 'section6_content',
                'type' => 'text',
                'value' => 'We retain personal information only as long as required to deliver services, communicate with you, and meet legal obligations. You may request access to, correction of, or deletion of your personal information by contacting us. We will respond within a reasonable timeframe and may ask for identity verification.',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 7 Title',
                'description' => 'Privacy Policy section 7 title',
                'slug' => 'section7_title',
                'type' => 'text',
                'value' => 'Updates to This Policy',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Section 7 Content',
                'description' => 'Privacy Policy section 7 content',
                'slug' => 'section7_content',
                'type' => 'text',
                'value' => 'We may update this Privacy Policy from time to time to reflect changes in our business or legal obligations. The most current version will always be available on our website.',
            ],
            [
                'parent' => 'privacy',
                'label' => 'Privacy Policy - Contact Email',
                'description' => 'Privacy Policy contact email',
                'slug' => 'contact_email',
                'type' => 'text',
                'value' => 'hello@thelanguagedesk.com.au',
            ],
        ];

        $table = $this->table('content_blocks');
        $table->insert($data)->save();
    }
}
