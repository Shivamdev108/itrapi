<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonalInfoModel extends Model
{
    protected $table = 'personal_info';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'itr_return_id',
        'first_name',
        'middle_name',
        'last_name',
        'surname_or_org_name',
        'pan',
        'date_of_birth',
        'employer_category',
        'aadhaar_card_no'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'itr_return_id' => 'required|integer',
        'first_name' => 'required|min_length[2]|max_length[75]',
        'last_name' => 'required|min_length[2]|max_length[75]',
        'pan' => 'required|exact_length[10]',
        'date_of_birth' => 'required|valid_date',
        'employer_category' => 'required|in_list[CGOV,SGOV,PSU,PE,PESG,PEPS,PEO,OTH,NA]'
    ];

    protected $validationMessages = [
        'itr_return_id' => [
            'required' => 'ITR return ID is required',
            'integer' => 'ITR return ID must be a valid integer'
        ],
        'first_name' => [
            'required' => 'First name is required',
            'min_length' => 'First name must be at least 2 characters long',
            'max_length' => 'First name cannot exceed 75 characters'
        ],
        'last_name' => [
            'required' => 'Last name is required',
            'min_length' => 'Last name must be at least 2 characters long',
            'max_length' => 'Last name cannot exceed 75 characters'
        ],
        'pan' => [
            'required' => 'PAN is required',
            'exact_length' => 'PAN must be exactly 10 characters long'
        ],
        'date_of_birth' => [
            'required' => 'Date of birth is required',
            'valid_date' => 'Date of birth must be a valid date'
        ],
        'employer_category' => [
            'required' => 'Employer category is required',
            'in_list' => 'Employer category must be one of the valid options'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
