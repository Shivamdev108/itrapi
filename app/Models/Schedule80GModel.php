<?php

namespace App\Models;

use CodeIgniter\Model;

class Schedule80GModel extends Model
{
    protected $table = 'schedule_80g';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'itr_return_id',
        'donation_type',
        'donee_name',
        'donee_address',
        'donee_pan',
        'amount',
        'financial_year',
        'donation_date',
        'receipt_number',
        'eligibility_percentage',
        'eligible_amount'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'itr_return_id' => 'required|integer',
        'donation_type' => 'required|max_length[100]',
        'donee_name' => 'required|max_length[255]',
        'amount' => 'required|numeric',
        'financial_year' => 'required|max_length[10]'
    ];

    protected $validationMessages = [
        'itr_return_id' => [
            'required' => 'ITR return ID is required',
            'integer' => 'ITR return ID must be a valid integer'
        ],
        'donation_type' => [
            'required' => 'Donation type is required',
            'max_length' => 'Donation type cannot exceed 100 characters'
        ],
        'donee_name' => [
            'required' => 'Donee name is required',
            'max_length' => 'Donee name cannot exceed 255 characters'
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
