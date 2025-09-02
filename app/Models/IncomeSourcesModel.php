<?php

namespace App\Models;

use CodeIgniter\Model;

class IncomeSourcesModel extends Model
{
    protected $table = 'income_sources';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'income_type',
        'source_name',
        'amount',
        'financial_year',
        'description',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'income_type' => 'required|min_length[2]|max_length[100]',
        'source_name' => 'required|min_length[2]|max_length[255]',
        'amount' => 'required|numeric',
        'financial_year' => 'required|min_length[4]|max_length[10]',
        'description' => 'permit_empty|max_length[65535]'
    ];

    protected $validationMessages = [
        'income_type' => [
            'required' => 'Income type is required',
            'min_length' => 'Income type must be at least 2 characters long',
            'max_length' => 'Income type cannot exceed 100 characters'
        ],
        'source_name' => [
            'required' => 'Source name is required',
            'min_length' => 'Source name must be at least 2 characters long',
            'max_length' => 'Source name cannot exceed 255 characters'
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
        'description' => [
            'max_length' => 'Description cannot exceed 65535 characters'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
