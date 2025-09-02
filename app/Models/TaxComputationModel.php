<?php

namespace App\Models;

use CodeIgniter\Model;

class TaxComputationModel extends Model
{
    protected $table = 'tax_computation';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'itr_return_id',
        'total_tax_payable',
        'rebate_87a',
        'tax_payable_on_rebate',
        'education_cess',
        'gross_tax_liability',
        'section_89',
        'net_tax_liability',
        'total_intrst_pay',
        'tot_tax_plus_intrst_pay'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'itr_return_id' => 'required|integer'
    ];

    protected $validationMessages = [
        'itr_return_id' => [
            'required' => 'ITR return ID is required',
            'integer' => 'ITR return ID must be a valid integer'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
