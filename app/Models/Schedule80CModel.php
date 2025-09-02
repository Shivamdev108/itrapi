<?php

namespace App\Models;

use CodeIgniter\Model;

class Schedule80CModel extends Model
{
    protected $table = 'schedule_80c';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'itr_return_id',
        'investment_type',
        'amount',
        'financial_year',
        'investment_date',
        'maturity_date',
        'institution_name',
        'policy_number',
        'proof_document'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'itr_return_id' => 'required|integer',
        'investment_type' => 'required|max_length[100]',
        'amount' => 'required|numeric',
        'financial_year' => 'required|max_length[10]'
    ];

    protected $validationMessages = [
        'itr_return_id' => [
            'required' => 'ITR return ID is required',
            'integer' => 'ITR return ID must be a valid integer'
        ],
        'investment_type' => [
            'required' => 'Investment type is required',
            'max_length' => 'Investment type cannot exceed 100 characters'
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
