<?php

namespace App\Controllers\Api;

use App\Models\BusinessIncomeModel;

class BusinessIncomeController extends BaseController
{
    protected $businessIncomeModel;

    public function __construct()
    {
        $this->businessIncomeModel = new BusinessIncomeModel();
    }

    /**
     * Get all business income records
     */
    public function index()
    {
        try {
            $businessIncome = $this->businessIncomeModel->findAll();
            return $this->successResponse($businessIncome, 'Business income records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve business income records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get business income by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Business income ID is required', 400);
            }

            $businessIncome = $this->businessIncomeModel->find($id);
            if (!$businessIncome) {
                return $this->notFoundResponse('Business income record not found');
            }

            return $this->successResponse($businessIncome, 'Business income record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve business income record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new business income record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'business_type' => 'required|min_length[2]|max_length[100]',
                'business_name' => 'required|min_length[2]|max_length[255]',
                'gross_receipts' => 'required|numeric',
                'financial_year' => 'required|min_length[4]|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');

            $businessIncomeId = $this->businessIncomeModel->insert($data);
            $businessIncome = $this->businessIncomeModel->find($businessIncomeId);

            return $this->successResponse($businessIncome, 'Business income record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create business income record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update business income record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Business income ID is required', 400);
            }

            $businessIncome = $this->businessIncomeModel->find($id);
            if (!$businessIncome) {
                return $this->notFoundResponse('Business income record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'business_type' => 'required|min_length[2]|max_length[100]',
                'business_name' => 'required|min_length[2]|max_length[255]',
                'gross_receipts' => 'required|numeric',
                'financial_year' => 'required|min_length[4]|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $data['updated_at'] = date('Y-m-d H:i:s');

            $this->businessIncomeModel->update($id, $data);
            $updatedBusinessIncome = $this->businessIncomeModel->find($id);

            return $this->successResponse($updatedBusinessIncome, 'Business income record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update business income record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete business income record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Business income ID is required', 400);
            }

            $businessIncome = $this->businessIncomeModel->find($id);
            if (!$businessIncome) {
                return $this->notFoundResponse('Business income record not found');
            }

            $this->businessIncomeModel->delete($id);

            return $this->successResponse(null, 'Business income record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete business income record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get business income by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $businessIncome = $this->businessIncomeModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($businessIncome, 'Business income records for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve business income records: ' . $e->getMessage(), 500);
        }
    }
}
