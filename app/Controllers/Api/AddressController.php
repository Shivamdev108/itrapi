<?php

namespace App\Controllers\Api;

use App\Models\AddressModel;

class AddressController extends BaseController
{
    protected $addressModel;

    public function __construct()
    {
        $this->addressModel = new AddressModel();
    }

    /**
     * Get all address records
     */
    public function index()
    {
        try {
            $addresses = $this->addressModel->findAll();
            return $this->successResponse($addresses, 'Address records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve address records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get address by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Address ID is required', 400);
            }

            $address = $this->addressModel->find($id);
            if (!$address) {
                return $this->notFoundResponse('Address record not found');
            }

            return $this->successResponse($address, 'Address record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve address record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new address record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'personal_info_id' => 'required|integer',
                'residence_no' => 'required|max_length[50]',
                'locality_or_area' => 'required|max_length[50]',
                'city_or_town_or_district' => 'required|max_length[50]',
                'email_address' => 'required|valid_email|max_length[125]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $addressId = $this->addressModel->insert($data);
            $address = $this->addressModel->find($addressId);

            return $this->successResponse($address, 'Address record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create address record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update address record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Address ID is required', 400);
            }

            $address = $this->addressModel->find($id);
            if (!$address) {
                return $this->notFoundResponse('Address record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'personal_info_id' => 'required|integer',
                'residence_no' => 'required|max_length[50]',
                'locality_or_area' => 'required|max_length[50]',
                'city_or_town_or_district' => 'required|max_length[50]',
                'email_address' => 'required|valid_email|max_length[125]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->addressModel->update($id, $data);
            $updatedAddress = $this->addressModel->find($id);

            return $this->successResponse($updatedAddress, 'Address record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update address record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete address record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Address ID is required', 400);
            }

            $address = $this->addressModel->find($id);
            if (!$address) {
                return $this->notFoundResponse('Address record not found');
            }

            $this->addressModel->delete($id);

            return $this->successResponse(null, 'Address record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete address record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get addresses by personal info ID
     */
    public function getByPersonalInfo($personalInfoId = null)
    {
        try {
            if (!$personalInfoId) {
                return $this->errorResponse('Personal info ID is required', 400);
            }

            $addresses = $this->addressModel->where('personal_info_id', $personalInfoId)->findAll();
            return $this->successResponse($addresses, 'Addresses for personal info ID ' . $personalInfoId . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve addresses: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get addresses by city
     */
    public function getByCity($city = null)
    {
        try {
            if (!$city) {
                return $this->errorResponse('City is required', 400);
            }

            $addresses = $this->addressModel->like('city_or_town_or_district', $city)->findAll();
            return $this->successResponse($addresses, 'Addresses in city ' . $city . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve addresses: ' . $e->getMessage(), 500);
        }
    }
}
