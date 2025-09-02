<?php

namespace App\Models;

use CodeIgniter\Model;

class AddressModel extends Model
{
    protected $table = 'address';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'personal_info_id',
        'residence_no',
        'residence_name',
        'road_or_street',
        'locality_or_area',
        'city_or_town_or_district',
        'state_code',
        'country_code',
        'pin_code',
        'zip_code',
        'std_code',
        'phone_no',
        'country_code_mobile',
        'mobile_no',
        'country_code_mobile_sec',
        'mobile_no_sec',
        'email_address',
        'email_address_sec'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'personal_info_id' => 'required|integer',
        'residence_no' => 'required|max_length[50]',
        'locality_or_area' => 'required|max_length[50]',
        'city_or_town_or_district' => 'required|max_length[50]',
        'email_address' => 'required|valid_email|max_length[125]'
    ];

    protected $validationMessages = [
        'personal_info_id' => [
            'required' => 'Personal info ID is required',
            'integer' => 'Personal info ID must be a valid integer'
        ],
        'residence_no' => [
            'required' => 'Residence number is required',
            'max_length' => 'Residence number cannot exceed 50 characters'
        ],
        'locality_or_area' => [
            'required' => 'Locality or area is required',
            'max_length' => 'Locality or area cannot exceed 50 characters'
        ],
        'city_or_town_or_district' => [
            'required' => 'City, town or district is required',
            'max_length' => 'City, town or district cannot exceed 50 characters'
        ],
        'email_address' => [
            'required' => 'Email address is required',
            'valid_email' => 'Please provide a valid email address',
            'max_length' => 'Email address cannot exceed 125 characters'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
