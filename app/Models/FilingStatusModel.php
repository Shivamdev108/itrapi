<?php

namespace App\Models;

use CodeIgniter\Model;

class FilingStatusModel extends Model
{
    protected $table = 'filing_status';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'itr_return_id',
        'filing_status',
        'filing_date',
        'acknowledgment_number',
        'financial_year',
        'processing_status',
        'remarks',
        'last_updated'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'itr_return_id' => 'required|integer',
        'filing_status' => 'required|max_length[50]',
        'filing_date' => 'required|valid_date',
        'acknowledgment_number' => 'required|max_length[50]',
        'financial_year' => 'required|max_length[10]'
    ];

    protected $validationMessages = [
        'itr_return_id' => [
            'required' => 'ITR return ID is required',
            'integer' => 'ITR return ID must be a valid integer'
        ],
        'filing_status' => [
            'required' => 'Filing status is required',
            'max_length' => 'Filing status cannot exceed 50 characters'
        ],
        'filing_date' => [
            'required' => 'Filing date is required',
            'valid_date' => 'Filing date must be a valid date'
        ],
        'acknowledgment_number' => [
            'required' => 'Acknowledgment number is required',
            'max_length' => 'Acknowledgment number cannot exceed 50 characters'
        ],
        'financial_year' => [
            'required' => 'Financial year is required',
            'max_length' => 'Financial year cannot exceed 10 characters'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
