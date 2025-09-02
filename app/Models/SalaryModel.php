<?php

namespace App\Models;

use CodeIgniter\Model;

class SalaryModel extends Model
{
    protected $table = 'salary';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'employer_name',
        'basic_salary',
        'hra',
        'da',
        'special_allowance',
        'bonus',
        'other_allowances',
        'total_salary',
        'financial_year',
        'employment_start_date',
        'employment_end_date',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'employer_name' => 'required|min_length[2]|max_length[255]',
        'basic_salary' => 'required|numeric',
        'hra' => 'permit_empty|numeric',
        'da' => 'permit_empty|numeric',
        'special_allowance' => 'permit_empty|numeric',
        'bonus' => 'permit_empty|numeric',
        'other_allowances' => 'permit_empty|numeric',
        'total_salary' => 'permit_empty|numeric',
        'financial_year' => 'required|min_length[4]|max_length[10]',
        'employment_start_date' => 'permit_empty|valid_date',
        'employment_end_date' => 'permit_empty|valid_date'
    ];

    protected $validationMessages = [
        'employer_name' => [
            'required' => 'Employer name is required',
            'min_length' => 'Employer name must be at least 2 characters long',
            'max_length' => 'Employer name cannot exceed 255 characters'
        ],
        'basic_salary' => [
            'required' => 'Basic salary is required',
            'numeric' => 'Basic salary must be a valid number'
        ],
        'hra' => [
            'numeric' => 'HRA must be a valid number'
        ],
        'da' => [
            'numeric' => 'DA must be a valid number'
        ],
        'special_allowance' => [
            'numeric' => 'Special allowance must be a valid number'
        ],
        'bonus' => [
            'numeric' => 'Bonus must be a valid number'
        ],
        'other_allowances' => [
            'numeric' => 'Other allowances must be a valid number'
        ],
        'total_salary' => [
            'numeric' => 'Total salary must be a valid number'
        ],
        'financial_year' => [
            'required' => 'Financial year is required',
            'min_length' => 'Financial year must be at least 4 characters long',
            'max_length' => 'Financial year cannot exceed 10 characters'
        ],
        'employment_start_date' => [
            'valid_date' => 'Employment start date must be a valid date'
        ],
        'employment_end_date' => [
            'valid_date' => 'Employment end date must be a valid date'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
