<?php

namespace App\Controllers\Api;

use App\Models\SalaryModel;

class SalaryController extends BaseController
{
    protected $salaryModel;

    public function __construct()
    {
        $this->salaryModel = new SalaryModel();
    }

    /**
     * Get all salary records
     */
    public function index()
    {
        try {
            $salaries = $this->salaryModel->findAll();
            return $this->successResponse($salaries, 'Salary records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve salary records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get salary by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Salary ID is required', 400);
            }

            $salary = $this->salaryModel->find($id);
            if (!$salary) {
                return $this->notFoundResponse('Salary record not found');
            }

            return $this->successResponse($salary, 'Salary record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve salary record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new salary record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'employer_name' => 'required|min_length[2]|max_length[255]',
                'basic_salary' => 'required|numeric',
                'financial_year' => 'required|min_length[4]|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');

            $salaryId = $this->salaryModel->insert($data);
            $salary = $this->salaryModel->find($salaryId);

            return $this->successResponse($salary, 'Salary record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create salary record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update salary record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Salary ID is required', 400);
            }

            $salary = $this->salaryModel->find($id);
            if (!$salary) {
                return $this->notFoundResponse('Salary record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'employer_name' => 'required|min_length[2]|max_length[255]',
                'basic_salary' => 'required|numeric',
                'financial_year' => 'required|min_length[4]|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $data['updated_at'] = date('Y-m-d H:i:s');

            $this->salaryModel->update($id, $data);
            $updatedSalary = $this->salaryModel->find($id);

            return $this->successResponse($updatedSalary, 'Salary record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update salary record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete salary record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Salary ID is required', 400);
            }

            $salary = $this->salaryModel->find($id);
            if (!$salary) {
                return $this->notFoundResponse('Salary record not found');
            }

            $this->salaryModel->delete($id);

            return $this->successResponse(null, 'Salary record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete salary record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get salary by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $salaries = $this->salaryModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($salaries, 'Salary records for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve salary records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get salary by employer
     */
    public function getByEmployer($employerName = null)
    {
        try {
            if (!$employerName) {
                return $this->errorResponse('Employer name is required', 400);
            }

            $salaries = $this->salaryModel->like('employer_name', $employerName)->findAll();
            return $this->successResponse($salaries, 'Salary records for employer ' . $employerName . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve salary records: ' . $e->getMessage(), 500);
        }
    }
}
