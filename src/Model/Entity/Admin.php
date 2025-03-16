<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;
use Cake\Auth\DefaultPasswordHasher;

class Admin extends Entity
{
    protected array $_accessible = [
        'username' => true,
        'password' => true,
        'email' => true,
        'full_name' => true,
        'active' => true,
        'created' => true,
        'modified' => true,
    ];

    protected array $_hidden = [
        'password',
    ];


    protected function _setPassword($password)
    {
        if (strlen($password) > 0) {
            return password_hash($password, PASSWORD_BCRYPT);
        }
    }
} 