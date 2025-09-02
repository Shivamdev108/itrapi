<?php

namespace App\Controllers\Api;

use App\Models\Schedule80DModel;

class Schedule80DController extends BaseController
{
    protected $schedule80DModel;

    public function __construct()
    {
        $this->schedule80DModel = new Schedule80DModel();
    }

    /**
     * Get all schedule 80D records
     */
    public function index()
    {
        try {
            $schedule80D = $this->schedule80DModel->findAll();
            return $this->successResponse($schedule80D, 'Schedule 80D records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80D records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80D by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Schedule 80D ID is required', 400);
            }

            $schedule80D = $this->schedule80DModel->find($id);
            if (!$schedule80D) {
                return $this->notFoundResponse('Schedule 80D record not found');
            }

            return $this->successResponse($schedule80D, 'Schedule 80D record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80D record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new schedule 80D record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'insurance_type' => 'required|max_length[100]',
                'amount' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $schedule80DId = $this->schedule80DModel->insert($data);
            $schedule80D = $this->schedule80DModel->find($schedule80DId);

            return $this->successResponse($schedule80D, 'Schedule 80D record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create schedule 80D record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update schedule 80D record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Schedule 80D ID is required', 400);
            }

            $schedule80D = $this->schedule80DModel->find($id);
            if (!$schedule80D) {
                return $this->notFoundResponse('Schedule 80D record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'insurance_type' => 'required|max_length[100]',
                'amount' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->schedule80DModel->update($id, $data);
            $updatedSchedule80D = $this->schedule80DModel->find($id);

            return $this->successResponse($updatedSchedule80D, 'Schedule 80D record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update schedule 80D record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete schedule 80D record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Schedule 80D ID is required', 400);
            }

            $schedule80D = $this->schedule80DModel->find($id);
            if (!$schedule80D) {
                return $this->notFoundResponse('Schedule 80D record not found');
            }

            $this->schedule80DModel->delete($id);

            return $this->successResponse(null, 'Schedule 80D record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete schedule 80D record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80D by ITR return ID
     */
    public function getByItrReturn($itrReturnId = null)
    {
        try {
            if (!$itrReturnId) {
                return $this->errorResponse('ITR return ID is required', 400);
            }

            $schedule80D = $this->schedule80DModel->where('itr_return_id', $itrReturnId)->findAll();
            return $this->successResponse($schedule80D, 'Schedule 80D for ITR return ID ' . $itrReturnId . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80D: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80D by insurance type
     */
    public function getByInsuranceType($insuranceType = null)
    {
        try {
            if (!$insuranceType) {
                return $this->errorResponse('Insurance type is required', 400);
            }

            $schedule80D = $this->schedule80DModel->like('insurance_type', $insuranceType)->findAll();
            return $this->successResponse($schedule80D, 'Schedule 80D for insurance type ' . $insuranceType . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80D: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80D by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $schedule80D = $this->schedule80DModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($schedule80D, 'Schedule 80D for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80D: ' . $e->getMessage(), 500);
        }
    }
}
