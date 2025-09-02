<?php

namespace App\Controllers\Api;

use App\Models\AuditDetailsModel;

class AuditDetailsController extends BaseController
{
    protected $auditDetailsModel;

    public function __construct()
    {
        $this->auditDetailsModel = new AuditDetailsModel();
    }

    /**
     * Get all audit details records
     */
    public function index()
    {
        try {
            $auditDetails = $this->auditDetailsModel->findAll();
            return $this->successResponse($auditDetails, 'Audit details records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve audit details records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get audit details by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Audit details ID is required', 400);
            }

            $auditDetails = $this->auditDetailsModel->find($id);
            if (!$auditDetails) {
                return $this->notFoundResponse('Audit details record not found');
            }

            return $this->successResponse($auditDetails, 'Audit details record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve audit details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new audit details record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'audit_required' => 'required|in_list[YES,NO]',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $auditDetailsId = $this->auditDetailsModel->insert($data);
            $auditDetails = $this->auditDetailsModel->find($auditDetailsId);

            return $this->successResponse($auditDetails, 'Audit details record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create audit details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update audit details record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Audit details ID is required', 400);
            }

            $auditDetails = $this->auditDetailsModel->find($id);
            if (!$auditDetails) {
                return $this->notFoundResponse('Audit details record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'audit_required' => 'required|in_list[YES,NO]',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->auditDetailsModel->update($id, $data);
            $updatedAuditDetails = $this->auditDetailsModel->find($id);

            return $this->successResponse($updatedAuditDetails, 'Audit details record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update audit details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete audit details record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Audit details ID is required', 400);
            }

            $auditDetails = $this->auditDetailsModel->find($id);
            if (!$auditDetails) {
                return $this->notFoundResponse('Audit details record not found');
            }

            $this->auditDetailsModel->delete($id);

            return $this->successResponse(null, 'Audit details record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete audit details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get audit details by ITR return ID
     */
    public function getByItrReturn($itrReturnId = null)
    {
        try {
            if (!$itrReturnId) {
                return $this->errorResponse('ITR return ID is required', 400);
            }

            $auditDetails = $this->auditDetailsModel->where('itr_return_id', $itrReturnId)->findAll();
            return $this->successResponse($auditDetails, 'Audit details for ITR return ID ' . $itrReturnId . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve audit details: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get audit details by audit requirement
     */
    public function getByAuditRequired($auditRequired = null)
    {
        try {
            if (!$auditRequired) {
                return $this->errorResponse('Audit requirement is required', 400);
            }

            $auditDetails = $this->auditDetailsModel->where('audit_required', $auditRequired)->findAll();
            return $this->successResponse($auditDetails, 'Audit details for requirement ' . $auditRequired . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve audit details: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get audit details by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $auditDetails = $this->auditDetailsModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($auditDetails, 'Audit details for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve audit details: ' . $e->getMessage(), 500);
        }
    }
}
