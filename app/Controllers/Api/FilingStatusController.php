<?php

namespace App\Controllers\Api;

use App\Models\FilingStatusModel;

class FilingStatusController extends BaseController
{
    protected $filingStatusModel;

    public function __construct()
    {
        $this->filingStatusModel = new FilingStatusModel();
    }

    /**
     * Get all filing status records
     */
    public function index()
    {
        try {
            $filingStatus = $this->filingStatusModel->findAll();
            return $this->successResponse($filingStatus, 'Filing status records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve filing status records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get filing status by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Filing status ID is required', 400);
            }

            $filingStatus = $this->filingStatusModel->find($id);
            if (!$filingStatus) {
                return $this->notFoundResponse('Filing status record not found');
            }

            return $this->successResponse($filingStatus, 'Filing status record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve filing status record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new filing status record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'filing_status' => 'required|max_length[50]',
                'filing_date' => 'required|valid_date',
                'acknowledgment_number' => 'required|max_length[50]',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $filingStatusId = $this->filingStatusModel->insert($data);
            $filingStatus = $this->filingStatusModel->find($filingStatusId);

            return $this->successResponse($filingStatus, 'Filing status record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create filing status record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update filing status record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Filing status ID is required', 400);
            }

            $filingStatus = $this->filingStatusModel->find($id);
            if (!$filingStatus) {
                return $this->notFoundResponse('Filing status record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'filing_status' => 'required|max_length[50]',
                'filing_date' => 'required|valid_date',
                'acknowledgment_number' => 'required|max_length[50]',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->filingStatusModel->update($id, $data);
            $updatedFilingStatus = $this->filingStatusModel->find($id);

            return $this->successResponse($updatedFilingStatus, 'Filing status record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update filing status record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete filing status record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Filing status ID is required', 400);
            }

            $filingStatus = $this->filingStatusModel->find($id);
            if (!$filingStatus) {
                return $this->notFoundResponse('Filing status record not found');
            }

            $this->filingStatusModel->delete($id);

            return $this->successResponse(null, 'Filing status record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete filing status record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get filing status by ITR return ID
     */
    public function getByItrReturn($itrReturnId = null)
    {
        try {
            if (!$itrReturnId) {
                return $this->errorResponse('ITR return ID is required', 400);
            }

            $filingStatus = $this->filingStatusModel->where('itr_return_id', $itrReturnId)->findAll();
            return $this->successResponse($filingStatus, 'Filing status for ITR return ID ' . $itrReturnId . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve filing status: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get filing status by status
     */
    public function getByStatus($status = null)
    {
        try {
            if (!$status) {
                return $this->errorResponse('Filing status is required', 400);
            }

            $filingStatus = $this->filingStatusModel->like('filing_status', $status)->findAll();
            return $this->successResponse($filingStatus, 'Filing status records with status ' . $status . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve filing status: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get filing status by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $filingStatus = $this->filingStatusModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($filingStatus, 'Filing status for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve filing status: ' . $e->getMessage(), 500);
        }
    }
}
