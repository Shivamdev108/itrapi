<?php

namespace App\Models;

use CodeIgniter\Model;

class CapitalGainsModel extends Model
{
    protected $table = 'capital_gains';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'itr_return_id',
        'asset_type',
        'asset_description',
        'purchase_date',
        'sale_date',
        'purchase_amount',
        'sale_amount',
        'cost_of_improvement',
        'transfer_expenses',
        'net_capital_gains',
        'financial_year',
        'long_term_gains',
        'short_term_gains'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'itr_return_id' => 'required|integer',
        'asset_type' => 'required|max_length[100]',
        'sale_amount' => 'required|numeric',
        'purchase_amount' => 'required|numeric',
        'financial_year' => 'required|max_length[10]'
    ];

    protected $validationMessages = [
        'itr_return_id' => [
            'required' => 'ITR return ID is required',
            'integer' => 'ITR return ID must be a valid integer'
        ],
        'asset_type' => [
            'required' => 'Asset type is required',
            'max_length' => 'Asset type cannot exceed 100 characters'
        ],
        'sale_amount' => [
            'required' => 'Sale amount is required',
            'numeric' => 'Sale amount must be a valid number'
        ],
        'purchase_amount' => [
            'required' => 'Purchase amount is required',
            'numeric' => 'Purchase amount must be a valid number'
        ],
        'financial_year' => [
            'required' => 'Financial year is required',
            'max_length' => 'Financial year cannot exceed 10 characters'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
