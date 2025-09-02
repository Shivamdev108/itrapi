<?php

namespace App\Controllers\Api;

use App\Models\DeductionsModel;

class DeductionsController extends BaseController
{
    protected $deductionsModel;

    public function __construct()
    {
        $this->deductionsModel = new DeductionsModel();
    }

    /**
     * Get all deductions records
     */
    public function index()
    {
        try {
            $deductions = $this->deductionsModel->findAll();
            return $this->successResponse($deductions, 'Deductions records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve deductions records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get deduction by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Deduction ID is required', 400);
            }

            $deduction = $this->deductionsModel->find($id);
            if (!$deduction) {
                return $this->notFoundResponse('Deduction record not found');
            }

            return $this->successResponse($deduction, 'Deduction record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve deduction record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new deduction record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'deduction_type' => 'required|min_length[2]|max_length[100]',
                'description' => 'required|min_length[2]|max_length[255]',
                'amount' => 'required|numeric',
                'financial_year' => 'required|min_length[4]|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');

            $deductionId = $this->deductionsModel->insert($data);
            $deduction = $this->deductionsModel->find($deductionId);

            return $this->successResponse($deduction, 'Deduction record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create deduction record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update deduction record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Deduction ID is required', 400);
            }

            $deduction = $this->deductionsModel->find($id);
            if (!$deduction) {
                return $this->notFoundResponse('Deduction record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'deduction_type' => 'required|min_length[2]|max_length[100]',
                'description' => 'required|min_length[2]|max_length[255]',
                'amount' => 'required|numeric',
                'financial_year' => 'required|min_length[4]|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $data['updated_at'] = date('Y-m-d H:i:s');

            $this->deductionsModel->update($id, $data);
            $updatedDeduction = $this->deductionsModel->find($id);

            return $this->successResponse($updatedDeduction, 'Deduction record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update deduction record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete deduction record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Deduction ID is required', 400);
            }

            $deduction = $this->deductionsModel->find($id);
            if (!$deduction) {
                return $this->notFoundResponse('Deduction record not found');
            }

            $this->deductionsModel->delete($id);

            return $this->successResponse(null, 'Deduction record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete deduction record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get deductions by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $deductions = $this->deductionsModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($deductions, 'Deductions for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve deductions: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get deductions by type
     */
    public function getByType($type = null)
    {
        try {
            if (!$type) {
                return $this->errorResponse('Deduction type is required', 400);
            }

            $deductions = $this->deductionsModel->like('deduction_type', $type)->findAll();
            return $this->successResponse($deductions, 'Deductions of type ' . $type . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve deductions: ' . $e->getMessage(), 500);
        }
    }
}
