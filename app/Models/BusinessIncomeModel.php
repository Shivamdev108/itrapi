<?php

namespace App\Models;

use CodeIgniter\Model;

class BusinessIncomeModel extends Model
{
    protected $table = 'business_income';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'business_type',
        'business_name',
        'gross_receipts',
        'expenses',
        'net_profit',
        'financial_year',
        'business_address',
        'gst_number',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'business_type' => 'required|min_length[2]|max_length[100]',
        'business_name' => 'required|min_length[2]|max_length[255]',
        'gross_receipts' => 'required|numeric',
        'expenses' => 'permit_empty|numeric',
        'net_profit' => 'permit_empty|numeric',
        'financial_year' => 'required|min_length[4]|max_length[10]',
        'business_address' => 'permit_empty|max_length[65535]',
        'gst_number' => 'permit_empty|max_length[20]'
    ];

    protected $validationMessages = [
        'business_type' => [
            'required' => 'Business type is required',
            'min_length' => 'Business type must be at least 2 characters long',
            'max_length' => 'Business type cannot exceed 100 characters'
        ],
        'business_name' => [
            'required' => 'Business name is required',
            'min_length' => 'Business name must be at least 2 characters long',
            'max_length' => 'Business name cannot exceed 255 characters'
        ],
        'gross_receipts' => [
            'required' => 'Gross receipts amount is required',
            'numeric' => 'Gross receipts must be a valid number'
        ],
        'expenses' => [
            'numeric' => 'Expenses must be a valid number'
        ],
        'net_profit' => [
            'numeric' => 'Net profit must be a valid number'
        ],
        'financial_year' => [
            'required' => 'Financial year is required',
            'min_length' => 'Financial year must be at least 4 characters long',
            'max_length' => 'Financial year cannot exceed 10 characters'
        ],
        'business_address' => [
            'max_length' => 'Business address cannot exceed 65535 characters'
        ],
        'gst_number' => [
            'max_length' => 'GST number cannot exceed 20 characters'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
