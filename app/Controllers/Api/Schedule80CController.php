<?php

namespace App\Controllers\Api;

use App\Models\Schedule80CModel;

class Schedule80CController extends BaseController
{
    protected $schedule80CModel;

    public function __construct()
    {
        $this->schedule80CModel = new Schedule80CModel();
    }

    /**
     * Get all schedule 80C records
     */
    public function index()
    {
        try {
            $schedule80C = $this->schedule80CModel->findAll();
            return $this->successResponse($schedule80C, 'Schedule 80C records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80C records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80C by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Schedule 80C ID is required', 400);
            }

            $schedule80C = $this->schedule80CModel->find($id);
            if (!$schedule80C) {
                return $this->notFoundResponse('Schedule 80C record not found');
            }

            return $this->successResponse($schedule80C, 'Schedule 80C record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80C record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new schedule 80C record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'investment_type' => 'required|max_length[100]',
                'amount' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $schedule80CId = $this->schedule80CModel->insert($data);
            $schedule80C = $this->schedule80CModel->find($schedule80CId);

            return $this->successResponse($schedule80C, 'Schedule 80C record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create schedule 80C record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update schedule 80C record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Schedule 80C ID is required', 400);
            }

            $schedule80C = $this->schedule80CModel->find($id);
            if (!$schedule80C) {
                return $this->notFoundResponse('Schedule 80C record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'investment_type' => 'required|max_length[100]',
                'amount' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->schedule80CModel->update($id, $data);
            $updatedSchedule80C = $this->schedule80CModel->find($id);

            return $this->successResponse($updatedSchedule80C, 'Schedule 80C record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update schedule 80C record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete schedule 80C record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Schedule 80C ID is required', 400);
            }

            $schedule80C = $this->schedule80CModel->find($id);
            if (!$schedule80C) {
                return $this->notFoundResponse('Schedule 80C record not found');
            }

            $this->schedule80CModel->delete($id);

            return $this->successResponse(null, 'Schedule 80C record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete schedule 80C record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80C by ITR return ID
     */
    public function getByItrReturn($itrReturnId = null)
    {
        try {
            if (!$itrReturnId) {
                return $this->errorResponse('ITR return ID is required', 400);
            }

            $schedule80C = $this->schedule80CModel->where('itr_return_id', $itrReturnId)->findAll();
            return $this->successResponse($schedule80C, 'Schedule 80C for ITR return ID ' . $itrReturnId . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80C: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80C by investment type
     */
    public function getByInvestmentType($investmentType = null)
    {
        try {
            if (!$investmentType) {
                return $this->errorResponse('Investment type is required', 400);
            }

            $schedule80C = $this->schedule80CModel->like('investment_type', $investmentType)->findAll();
            return $this->successResponse($schedule80C, 'Schedule 80C for investment type ' . $investmentType . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80C: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80C by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $schedule80C = $this->schedule80CModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($schedule80C, 'Schedule 80C for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80C: ' . $e->getMessage(), 500);
        }
    }
}
