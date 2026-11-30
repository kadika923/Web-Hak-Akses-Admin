<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    // 'role' ada di sini agar seeder/admin bisa mengisinya. Form register TIDAK
    // BOLEH meneruskan input 'role' dari POST.
    protected $allowedFields    = ['nama', 'email', 'password', 'role'];
    protected $useTimestamps    = true;
    protected $beforeInsert     = ['hashPassword'];
    protected $beforeUpdate     = ['hashPassword'];

    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}