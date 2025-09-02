<?php

namespace App\Controllers\Api;

use App\Models\CapitalGainsModel;

class CapitalGainsController extends BaseController
{
    protected $capitalGainsModel;

    public function __construct()
    {
        $this->capitalGainsModel = new CapitalGainsModel();
    }

    /**
     * Get all capital gains records
     */
    public function index()
    {
        try {
            $capitalGains = $this->capitalGainsModel->findAll();
            return $this->successResponse($capitalGains, 'Capital gains records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve capital gains records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get capital gains by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Capital gains ID is required', 400);
            }

            $capitalGains = $this->capitalGainsModel->find($id);
            if (!$capitalGains) {
                return $this->notFoundResponse('Capital gains record not found');
            }

            return $this->successResponse($capitalGains, 'Capital gains record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve capital gains record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new capital gains record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'asset_type' => 'required|max_length[100]',
                'sale_amount' => 'required|numeric',
                'purchase_amount' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $capitalGainsId = $this->capitalGainsModel->insert($data);
            $capitalGains = $this->capitalGainsModel->find($capitalGainsId);

            return $this->successResponse($capitalGains, 'Capital gains record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create capital gains record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update capital gains record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Capital gains ID is required', 400);
            }

            $capitalGains = $this->capitalGainsModel->find($id);
            if (!$capitalGains) {
                return $this->notFoundResponse('Capital gains record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'asset_type' => 'required|max_length[100]',
                'sale_amount' => 'required|numeric',
                'purchase_amount' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->capitalGainsModel->update($id, $data);
            $updatedCapitalGains = $this->capitalGainsModel->find($id);

            return $this->successResponse($updatedCapitalGains, 'Capital gains record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update capital gains record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete capital gains record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Capital gains ID is required', 400);
            }

            $capitalGains = $this->capitalGainsModel->find($id);
            if (!$capitalGains) {
                return $this->notFoundResponse('Capital gains record not found');
            }

            $this->capitalGainsModel->delete($id);

            return $this->successResponse(null, 'Capital gains record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete capital gains record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get capital gains by ITR return ID
     */
    public function getByItrReturn($itrReturnId = null)
    {
        try {
            if (!$itrReturnId) {
                return $this->errorResponse('ITR return ID is required', 400);
            }

            $capitalGains = $this->capitalGainsModel->where('itr_return_id', $itrReturnId)->findAll();
            return $this->successResponse($capitalGains, 'Capital gains for ITR return ID ' . $itrReturnId . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve capital gains: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get capital gains by asset type
     */
    public function getByAssetType($assetType = null)
    {
        try {
            if (!$assetType) {
                return $this->errorResponse('Asset type is required', 400);
            }

            $capitalGains = $this->capitalGainsModel->like('asset_type', $assetType)->findAll();
            return $this->successResponse($capitalGains, 'Capital gains for asset type ' . $assetType . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve capital gains: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get capital gains by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $capitalGains = $this->capitalGainsModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($capitalGains, 'Capital gains for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve capital gains: ' . $e->getMessage(), 500);
        }
    }
}
