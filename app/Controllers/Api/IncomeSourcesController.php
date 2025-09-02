<?php

namespace App\Controllers\Api;

use App\Models\IncomeSourcesModel;

class IncomeSourcesController extends BaseController
{
    protected $incomeSourcesModel;

    public function __construct()
    {
        $this->incomeSourcesModel = new IncomeSourcesModel();
    }

    /**
     * Get all income sources records
     */
    public function index()
    {
        try {
            $incomeSources = $this->incomeSourcesModel->findAll();
            return $this->successResponse($incomeSources, 'Income sources records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve income sources records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get income source by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Income source ID is required', 400);
            }

            $incomeSource = $this->incomeSourcesModel->find($id);
            if (!$incomeSource) {
                return $this->notFoundResponse('Income source record not found');
            }

            return $this->successResponse($incomeSource, 'Income source record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve income source record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new income source record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'income_type' => 'required|min_length[2]|max_length[100]',
                'source_name' => 'required|min_length[2]|max_length[255]',
                'amount' => 'required|numeric',
                'financial_year' => 'required|min_length[4]|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');

            $incomeSourceId = $this->incomeSourcesModel->insert($data);
            $incomeSource = $this->incomeSourcesModel->find($incomeSourceId);

            return $this->successResponse($incomeSource, 'Income source record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create income source record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update income source record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Income source ID is required', 400);
            }

            $incomeSource = $this->incomeSourcesModel->find($id);
            if (!$incomeSource) {
                return $this->notFoundResponse('Income source record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'income_type' => 'required|min_length[2]|max_length[100]',
                'source_name' => 'required|min_length[2]|max_length[255]',
                'amount' => 'required|numeric',
                'financial_year' => 'required|min_length[4]|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $data['updated_at'] = date('Y-m-d H:i:s');

            $this->incomeSourcesModel->update($id, $data);
            $updatedIncomeSource = $this->incomeSourcesModel->find($id);

            return $this->successResponse($updatedIncomeSource, 'Income source record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update income source record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete income source record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Income source ID is required', 400);
            }

            $incomeSource = $this->incomeSourcesModel->find($id);
            if (!$incomeSource) {
                return $this->notFoundResponse('Income source record not found');
            }

            $this->incomeSourcesModel->delete($id);

            return $this->successResponse(null, 'Income source record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete income source record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get income sources by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $incomeSources = $this->incomeSourcesModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($incomeSources, 'Income sources for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve income sources: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get income sources by type
     */
    public function getByType($type = null)
    {
        try {
            if (!$type) {
                return $this->errorResponse('Income type is required', 400);
            }

            $incomeSources = $this->incomeSourcesModel->like('income_type', $type)->findAll();
            return $this->successResponse($incomeSources, 'Income sources of type ' . $type . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve income sources: ' . $e->getMessage(), 500);
        }
    }
}
