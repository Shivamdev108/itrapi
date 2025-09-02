<?php

namespace App\Controllers\Api;

use App\Models\BankDetailsModel;

class BankDetailsController extends BaseController
{
    protected $bankDetailsModel;

    public function __construct()
    {
        $this->bankDetailsModel = new BankDetailsModel();
    }

    /**
     * Get all bank details records
     */
    public function index()
    {
        try {
            $bankDetails = $this->bankDetailsModel->findAll();
            return $this->successResponse($bankDetails, 'Bank details records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve bank details records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get bank details by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Bank details ID is required', 400);
            }

            $bankDetails = $this->bankDetailsModel->find($id);
            if (!$bankDetails) {
                return $this->notFoundResponse('Bank details record not found');
            }

            return $this->successResponse($bankDetails, 'Bank details record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve bank details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new bank details record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'ifsc_code' => 'required|exact_length[11]',
                'bank_name' => 'required|max_length[125]',
                'bank_account_no' => 'required|max_length[20]',
                'account_type' => 'required|in_list[SB,CA,CC,OD,NRO,OTH,SAVINGS,CURRENT]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $data['created_at'] = date('Y-m-d H:i:s');

            $bankDetailsId = $this->bankDetailsModel->insert($data);
            $bankDetails = $this->bankDetailsModel->find($bankDetailsId);

            return $this->successResponse($bankDetails, 'Bank details record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create bank details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update bank details record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Bank details ID is required', 400);
            }

            $bankDetails = $this->bankDetailsModel->find($id);
            if (!$bankDetails) {
                return $this->notFoundResponse('Bank details record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'ifsc_code' => 'required|exact_length[11]',
                'bank_name' => 'required|max_length[125]',
                'bank_account_no' => 'required|max_length[20]',
                'account_type' => 'required|in_list[SB,CA,CC,OD,NRO,OTH,SAVINGS,CURRENT]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->bankDetailsModel->update($id, $data);
            $updatedBankDetails = $this->bankDetailsModel->find($id);

            return $this->successResponse($updatedBankDetails, 'Bank details record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update bank details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete bank details record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Bank details ID is required', 400);
            }

            $bankDetails = $this->bankDetailsModel->find($id);
            if (!$bankDetails) {
                return $this->notFoundResponse('Bank details record not found');
            }

            $this->bankDetailsModel->delete($id);

            return $this->successResponse(null, 'Bank details record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete bank details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get bank details by IFSC code
     */
    public function getByIfsc($ifscCode = null)
    {
        try {
            if (!$ifscCode) {
                return $this->errorResponse('IFSC code is required', 400);
            }

            $bankDetails = $this->bankDetailsModel->where('ifsc_code', $ifscCode)->findAll();
            return $this->successResponse($bankDetails, 'Bank details for IFSC code ' . $ifscCode . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve bank details: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get bank details by bank name
     */
    public function getByBankName($bankName = null)
    {
        try {
            if (!$bankName) {
                return $this->errorResponse('Bank name is required', 400);
            }

            $bankDetails = $this->bankDetailsModel->like('bank_name', $bankName)->findAll();
            return $this->successResponse($bankDetails, 'Bank details for bank ' . $bankName . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve bank details: ' . $e->getMessage(), 500);
        }
    }
}
