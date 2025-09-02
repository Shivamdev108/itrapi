<?php

namespace App\Controllers\Api;

use App\Models\Schedule80GModel;

class Schedule80GController extends BaseController
{
    protected $schedule80GModel;

    public function __construct()
    {
        $this->schedule80GModel = new Schedule80GModel();
    }

    /**
     * Get all schedule 80G records
     */
    public function index()
    {
        try {
            $schedule80G = $this->schedule80GModel->findAll();
            return $this->successResponse($schedule80G, 'Schedule 80G records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80G records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80G by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Schedule 80G ID is required', 400);
            }

            $schedule80G = $this->schedule80GModel->find($id);
            if (!$schedule80G) {
                return $this->notFoundResponse('Schedule 80G record not found');
            }

            return $this->successResponse($schedule80G, 'Schedule 80G record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80G record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new schedule 80G record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'donation_type' => 'required|max_length[100]',
                'donee_name' => 'required|max_length[255]',
                'amount' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $schedule80GId = $this->schedule80GModel->insert($data);
            $schedule80G = $this->schedule80GModel->find($schedule80GId);

            return $this->successResponse($schedule80G, 'Schedule 80G record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create schedule 80G record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update schedule 80G record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Schedule 80G ID is required', 400);
            }

            $schedule80G = $this->schedule80GModel->find($id);
            if (!$schedule80G) {
                return $this->notFoundResponse('Schedule 80G record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'donation_type' => 'required|max_length[100]',
                'donee_name' => 'required|max_length[255]',
                'amount' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->schedule80GModel->update($id, $data);
            $updatedSchedule80G = $this->schedule80GModel->find($id);

            return $this->successResponse($updatedSchedule80G, 'Schedule 80G record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update schedule 80G record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete schedule 80G record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Schedule 80G ID is required', 400);
            }

            $schedule80G = $this->schedule80GModel->find($id);
            if (!$schedule80G) {
                return $this->notFoundResponse('Schedule 80G record not found');
            }

            $this->schedule80GModel->delete($id);

            return $this->successResponse(null, 'Schedule 80G record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete schedule 80G record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80G by ITR return ID
     */
    public function getByItrReturn($itrReturnId = null)
    {
        try {
            if (!$itrReturnId) {
                return $this->errorResponse('ITR return ID is required', 400);
            }

            $schedule80G = $this->schedule80GModel->where('itr_return_id', $itrReturnId)->findAll();
            return $this->successResponse($schedule80G, 'Schedule 80G for ITR return ID ' . $itrReturnId . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80G: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80G by donation type
     */
    public function getByDonationType($donationType = null)
    {
        try {
            if (!$donationType) {
                return $this->errorResponse('Donation type is required', 400);
            }

            $schedule80G = $this->schedule80GModel->like('donation_type', $donationType)->findAll();
            return $this->successResponse($schedule80G, 'Schedule 80G for donation type ' . $donationType . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80G: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get schedule 80G by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $schedule80G = $this->schedule80GModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($schedule80G, 'Schedule 80G for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve schedule 80G: ' . $e->getMessage(), 500);
        }
    }
}
