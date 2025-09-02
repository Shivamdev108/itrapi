<?php

namespace App\Models;

use CodeIgniter\Model;

class RentDetailsModel extends Model
{
    protected $table = 'rent_details';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'itr_return_id',
        'property_address',
        'monthly_rent',
        'annual_rent',
        'tenant_name',
        'tenant_pan',
        'financial_year',
        'rent_received_date',
        'property_type',
        'rent_period_from',
        'rent_period_to'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'itr_return_id' => 'required|integer',
        'property_address' => 'required|max_length[500]',
        'monthly_rent' => 'required|numeric',
        'financial_year' => 'required|max_length[10]'
    ];

    protected $validationMessages = [
        'itr_return_id' => [
            'required' => 'ITR return ID is required',
            'integer' => 'ITR return ID must be a valid integer'
        ],
        'property_address' => [
            'required' => 'Property address is required',
            'max_length' => 'Property address cannot exceed 500 characters'
        ],
        'monthly_rent' => [
            'required' => 'Monthly rent is required',
            'numeric' => 'Monthly rent must be a valid number'
        ],
        'financial_year' => [
            'required' => 'Financial year is required',
            'max_length' => 'Financial year cannot exceed 10 characters'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
