<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    // 'is_super' SENGAJA tidak ada di sini: status Admin Kampus tidak bisa
    // diubah lewat mass-assignment (form, seeder via model, dsb).
    protected $allowedFields = ['nama', 'email', 'no_hp', 'bio', 'password', 'role'];
    protected $useTimestamps = true;
    protected $beforeInsert  = ['hashPassword'];
    protected $beforeUpdate  = ['hashPassword', 'lindungiAdminKampus'];
    protected $beforeDelete  = ['tolakHapusAdminKampus'];

    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    /**
     * Lapis pertahanan TERAKHIR (selain filter, controller, dan tampilan):
     * role akun Admin Kampus tidak boleh berubah dari 'admin', siapa pun
     * pelakunya dan lewat jalur apa pun yang memakai model ini.
     */
    protected function lindungiAdminKampus(array $data): array
    {
        if (! isset($data['data']['role']) || empty($data['id'])) {
            return $data;
        }
        foreach ((array) $data['id'] as $id) {
            $user = $this->db->table('users')->select('is_super')->where('id', $id)->get()->getRowArray();
            if ($user && (int) $user['is_super'] === 1 && $data['data']['role'] !== 'admin') {
                throw new \RuntimeException('Admin Kampus tidak dapat diturunkan rolenya.');
            }
        }
        return $data;
    }

    protected function tolakHapusAdminKampus(array $data): array
    {
        $ids = array_filter((array) ($data['id'] ?? []));
        if ($ids === []) {
            return $data;
        }
        $ada = $this->db->table('users')->whereIn('id', $ids)->where('is_super', 1)->countAllResults();
        if ($ada > 0) {
            throw new \RuntimeException('Admin Kampus tidak dapat dihapus.');
        }
        return $data;
    }
}
