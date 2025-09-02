<?php

namespace App\Models;

use CodeIgniter\Model;

class BankDetailsModel extends Model
{
    protected $table = 'bank_details';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'itr_return_id',
        'refund_details_id',
        'ifsc_code',
        'bank_name',
        'bank_account_no',
        'account_holder_name',
        'account_type',
        'use_for_refund',
        'created_at'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';

    protected $validationRules = [
        'ifsc_code' => 'required|exact_length[11]',
        'bank_name' => 'required|max_length[125]',
        'bank_account_no' => 'required|max_length[20]',
        'account_type' => 'required|in_list[SB,CA,CC,OD,NRO,OTH,SAVINGS,CURRENT]'
    ];

    protected $validationMessages = [
        'ifsc_code' => [
            'required' => 'IFSC code is required',
            'exact_length' => 'IFSC code must be exactly 11 characters long'
        ],
        'bank_name' => [
            'required' => 'Bank name is required',
            'max_length' => 'Bank name cannot exceed 125 characters'
        ],
        'bank_account_no' => [
            'required' => 'Bank account number is required',
            'max_length' => 'Bank account number cannot exceed 20 characters'
        ],
        'account_type' => [
            'required' => 'Account type is required',
            'in_list' => 'Account type must be one of the valid options'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
