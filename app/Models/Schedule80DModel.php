<?php

namespace App\Models;

use CodeIgniter\Model;

class Schedule80DModel extends Model
{
    protected $table = 'schedule_80d';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'itr_return_id',
        'insurance_type',
        'policy_number',
        'insurance_company',
        'premium_amount',
        'amount',
        'financial_year',
        'policy_start_date',
        'policy_end_date',
        'insured_person_name',
        'relationship'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'itr_return_id' => 'required|integer',
        'insurance_type' => 'required|max_length[100]',
        'amount' => 'required|numeric',
        'financial_year' => 'required|max_length[10]'
    ];

    protected $validationMessages = [
        'itr_return_id' => [
            'required' => 'ITR return ID is required',
            'integer' => 'ITR return ID must be a valid integer'
        ],
        'insurance_type' => [
            'required' => 'Insurance type is required',
            'max_length' => 'Insurance type cannot exceed 100 characters'
        ],
        'amount' => [
            'required' => 'Amount is required',
            'numeric' => 'Amount must be a valid number'
        ],
        'financial_year' => [
            'required' => 'Financial year is required',
            'max_length' => 'Financial year cannot exceed 10 characters'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
