<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

class AdminEmailSeed extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            [
                'parent' => 'global',
                'label' => 'Admin Email',
                'description' => 'Only the admin email can edit the website content.',
                'slug' => 'admin_email',
                'type' => 'text',
                'value' => 'taniapineda.stuart@gmail.com',
            ],
        ];

        $table = $this->table('content_blocks');
        $table->insert($data)->save();
    }
}
