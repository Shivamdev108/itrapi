<?php

namespace App\Models;

use CodeIgniter\Model;

class PropertyDetailsModel extends Model
{
    protected $table = 'property_details';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'itr_return_id',
        'property_type',
        'property_address',
        'annual_value',
        'municipal_taxes',
        'interest_on_borrowed_capital',
        'repairs_and_insurance',
        'net_annual_value',
        'financial_year',
        'property_usage',
        'ownership_type'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'itr_return_id' => 'required|integer',
        'property_type' => 'required|max_length[100]',
        'property_address' => 'required|max_length[500]',
        'annual_value' => 'required|numeric',
        'financial_year' => 'required|max_length[10]'
    ];

    protected $validationMessages = [
        'itr_return_id' => [
            'required' => 'ITR return ID is required',
            'integer' => 'ITR return ID must be a valid integer'
        ],
        'property_type' => [
            'required' => 'Property type is required',
            'max_length' => 'Property type cannot exceed 100 characters'
        ],
        'property_address' => [
            'required' => 'Property address is required',
            'max_length' => 'Property address cannot exceed 500 characters'
        ],
        'annual_value' => [
            'required' => 'Annual value is required',
            'numeric' => 'Annual value must be a valid number'
        ],
        'financial_year' => [
            'required' => 'Financial year is required',
            'max_length' => 'Financial year cannot exceed 10 characters'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
