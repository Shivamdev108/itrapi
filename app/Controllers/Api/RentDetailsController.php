<?php

namespace App\Controllers\Api;

use App\Models\RentDetailsModel;

class RentDetailsController extends BaseController
{
    protected $rentDetailsModel;

    public function __construct()
    {
        $this->rentDetailsModel = new RentDetailsModel();
    }

    /**
     * Get all rent details records
     */
    public function index()
    {
        try {
            $rentDetails = $this->rentDetailsModel->findAll();
            return $this->successResponse($rentDetails, 'Rent details records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve rent details records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get rent details by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Rent details ID is required', 400);
            }

            $rentDetails = $this->rentDetailsModel->find($id);
            if (!$rentDetails) {
                return $this->notFoundResponse('Rent details record not found');
            }

            return $this->successResponse($rentDetails, 'Rent details record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve rent details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new rent details record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'property_address' => 'required|max_length[500]',
                'monthly_rent' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $rentDetailsId = $this->rentDetailsModel->insert($data);
            $rentDetails = $this->rentDetailsModel->find($rentDetailsId);

            return $this->successResponse($rentDetails, 'Rent details record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create rent details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update rent details record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Rent details ID is required', 400);
            }

            $rentDetails = $this->rentDetailsModel->find($id);
            if (!$rentDetails) {
                return $this->notFoundResponse('Rent details record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'property_address' => 'required|max_length[500]',
                'monthly_rent' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->rentDetailsModel->update($id, $data);
            $updatedRentDetails = $this->rentDetailsModel->find($id);

            return $this->successResponse($updatedRentDetails, 'Rent details record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update rent details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete rent details record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Rent details ID is required', 400);
            }

            $rentDetails = $this->rentDetailsModel->find($id);
            if (!$rentDetails) {
                return $this->notFoundResponse('Rent details record not found');
            }

            $this->rentDetailsModel->delete($id);

            return $this->successResponse(null, 'Rent details record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete rent details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get rent details by ITR return ID
     */
    public function getByItrReturn($itrReturnId = null)
    {
        try {
            if (!$itrReturnId) {
                return $this->errorResponse('ITR return ID is required', 400);
            }

            $rentDetails = $this->rentDetailsModel->where('itr_return_id', $itrReturnId)->findAll();
            return $this->successResponse($rentDetails, 'Rent details for ITR return ID ' . $itrReturnId . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve rent details: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get rent details by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $rentDetails = $this->rentDetailsModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($rentDetails, 'Rent details for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve rent details: ' . $e->getMessage(), 500);
        }
    }
}
