<?php

namespace App\Controllers\Api;

use App\Models\TaxComputationModel;

class TaxComputationController extends BaseController
{
    protected $taxComputationModel;

    public function __construct()
    {
        $this->taxComputationModel = new TaxComputationModel();
    }

    /**
     * Get all tax computation records
     */
    public function index()
    {
        try {
            $taxComputations = $this->taxComputationModel->findAll();
            return $this->successResponse($taxComputations, 'Tax computation records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve tax computation records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get tax computation by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Tax computation ID is required', 400);
            }

            $taxComputation = $this->taxComputationModel->find($id);
            if (!$taxComputation) {
                return $this->notFoundResponse('Tax computation record not found');
            }

            return $this->successResponse($taxComputation, 'Tax computation record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve tax computation record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new tax computation record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $taxComputationId = $this->taxComputationModel->insert($data);
            $taxComputation = $this->taxComputationModel->find($taxComputationId);

            return $this->successResponse($taxComputation, 'Tax computation record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create tax computation record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update tax computation record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Tax computation ID is required', 400);
            }

            $taxComputation = $this->taxComputationModel->find($id);
            if (!$taxComputation) {
                return $this->notFoundResponse('Tax computation record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->taxComputationModel->update($id, $data);
            $updatedTaxComputation = $this->taxComputationModel->find($id);

            return $this->successResponse($updatedTaxComputation, 'Tax computation record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update tax computation record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete tax computation record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Tax computation ID is required', 400);
            }

            $taxComputation = $this->taxComputationModel->find($id);
            if (!$taxComputation) {
                return $this->notFoundResponse('Tax computation record not found');
            }

            $this->taxComputationModel->delete($id);

            return $this->successResponse(null, 'Tax computation record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete tax computation record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get tax computation by ITR return ID
     */
    public function getByItrReturn($itrReturnId = null)
    {
        try {
            if (!$itrReturnId) {
                return $this->errorResponse('ITR return ID is required', 400);
            }

            $taxComputations = $this->taxComputationModel->where('itr_return_id', $itrReturnId)->findAll();
            return $this->successResponse($taxComputations, 'Tax computations for ITR return ID ' . $itrReturnId . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve tax computations: ' . $e->getMessage(), 500);
        }
    }
}
