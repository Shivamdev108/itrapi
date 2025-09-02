<?php

namespace App\Models;

use CodeIgniter\Model;

class DeductionsModel extends Model
{
    protected $table = 'deductions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'deduction_type',
        'description',
        'amount',
        'financial_year',
        'proof_document',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'deduction_type' => 'required|min_length[2]|max_length[100]',
        'description' => 'required|min_length[2]|max_length[255]',
        'amount' => 'required|numeric',
        'financial_year' => 'required|min_length[4]|max_length[10]',
        'proof_document' => 'permit_empty|max_length[255]'
    ];

    protected $validationMessages = [
        'deduction_type' => [
            'required' => 'Deduction type is required',
            'min_length' => 'Deduction type must be at least 2 characters long',
            'max_length' => 'Deduction type cannot exceed 100 characters'
        ],
        'description' => [
            'required' => 'Description is required',
            'min_length' => 'Description must be at least 2 characters long',
            'max_length' => 'Description cannot exceed 255 characters'
        ],
        'amount' => [
            'required' => 'Amount is required',
            'numeric' => 'Amount must be a valid number'
        ],
        'financial_year' => [
            'required' => 'Financial year is required',
            'min_length' => 'Financial year must be at least 4 characters long',
            'max_length' => 'Financial year cannot exceed 10 characters'
        ],
        'proof_document' => [
            'max_length' => 'Proof document path cannot exceed 255 characters'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
