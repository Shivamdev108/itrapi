<?php

namespace App\Models;

use CodeIgniter\Model;

class ItrFormsModel extends Model
{
    protected $table = 'itr_forms';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'form_name',
        'form_description',
        'is_active',
        'created_at',
        'updated_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'form_name' => 'required|max_length[50]',
        'form_description' => 'required|max_length[500]',
        'is_active' => 'required|in_list[YES,NO]'
    ];

    protected $validationMessages = [
        'form_name' => [
            'required' => 'Form name is required',
            'max_length' => 'Form name cannot exceed 50 characters'
        ],
        'form_description' => [
            'required' => 'Form description is required',
            'max_length' => 'Form description cannot exceed 500 characters'
        ],
        'is_active' => [
            'required' => 'Active status is required',
            'in_list' => 'Active status must be either YES or NO'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];
}
