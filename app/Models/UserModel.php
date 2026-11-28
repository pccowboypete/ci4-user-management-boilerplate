<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields = [
        'username',
        'email',
        'password',
        'role',
        'status',
        'last_login',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'username' => [
            'rules' => 'required|min_length[3]|max_length[100]|alpha_numeric_punct|is_unique[users.username]',
            'errors' => [
                'required' => 'Username is required.',
                'min_length' => 'Username must be at least 3 characters.',
                'max_length' => 'Username cannot exceed 100 characters.',
                'alpha_numeric_punct' => 'Username contains invalid characters.',
            ],
        ],
        'email' => [
            'rules' => 'required|valid_email|max_length[255]|is_unique[users.email]',
            'errors' => [
                'required' => 'Email address is required.',
                'valid_email' => 'Please enter a valid email address.',
                'max_length' => 'Email cannot exceed 255 characters.',
            ],
        ],
        'role' => [
            'rules' => 'required|in_list[superadmin,admin,editor,viewer]',
            'errors' => [
                'required' => 'User role is required.',
                'in_list' => 'Invalid user role.',
            ],
        ],
        'status' => [
            'rules' => 'required|in_list[active,deactivated]',
            'errors' => [
                'required' => 'Account status is required.',
                'in_list' => 'Invalid account status.',
            ],
        ],
    ];

    protected $validationMessages = [];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = ['hashPassword'];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password']) && $data['data']['password'] !== '') {
            $data['data']['password'] = password_hash(
                $data['data']['password'],
                PASSWORD_DEFAULT
            );
        }

        return $data;
    }
}
