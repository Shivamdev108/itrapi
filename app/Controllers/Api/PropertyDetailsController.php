<?php

namespace App\Controllers\Api;

use App\Models\PropertyDetailsModel;

class PropertyDetailsController extends BaseController
{
    protected $propertyDetailsModel;

    public function __construct()
    {
        $this->propertyDetailsModel = new PropertyDetailsModel();
    }

    /**
     * Get all property details records
     */
    public function index()
    {
        try {
            $propertyDetails = $this->propertyDetailsModel->findAll();
            return $this->successResponse($propertyDetails, 'Property details records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve property details records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get property details by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Property details ID is required', 400);
            }

            $propertyDetails = $this->propertyDetailsModel->find($id);
            if (!$propertyDetails) {
                return $this->notFoundResponse('Property details record not found');
            }

            return $this->successResponse($propertyDetails, 'Property details record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve property details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new property details record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'property_type' => 'required|max_length[100]',
                'property_address' => 'required|max_length[500]',
                'annual_value' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $propertyDetailsId = $this->propertyDetailsModel->insert($data);
            $propertyDetails = $this->propertyDetailsModel->find($propertyDetailsId);

            return $this->successResponse($propertyDetails, 'Property details record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create property details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update property details record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Property details ID is required', 400);
            }

            $propertyDetails = $this->propertyDetailsModel->find($id);
            if (!$propertyDetails) {
                return $this->notFoundResponse('Property details record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'itr_return_id' => 'required|integer',
                'property_type' => 'required|max_length[100]',
                'property_address' => 'required|max_length[500]',
                'annual_value' => 'required|numeric',
                'financial_year' => 'required|max_length[10]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->propertyDetailsModel->update($id, $data);
            $updatedPropertyDetails = $this->propertyDetailsModel->find($id);

            return $this->successResponse($updatedPropertyDetails, 'Property details record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update property details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete property details record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Property details ID is required', 400);
            }

            $propertyDetails = $this->propertyDetailsModel->find($id);
            if (!$propertyDetails) {
                return $this->notFoundResponse('Property details record not found');
            }

            $this->propertyDetailsModel->delete($id);

            return $this->successResponse(null, 'Property details record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete property details record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get property details by ITR return ID
     */
    public function getByItrReturn($itrReturnId = null)
    {
        try {
            if (!$itrReturnId) {
                return $this->errorResponse('ITR return ID is required', 400);
            }

            $propertyDetails = $this->propertyDetailsModel->where('itr_return_id', $itrReturnId)->findAll();
            return $this->successResponse($propertyDetails, 'Property details for ITR return ID ' . $itrReturnId . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve property details: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get property details by property type
     */
    public function getByPropertyType($propertyType = null)
    {
        try {
            if (!$propertyType) {
                return $this->errorResponse('Property type is required', 400);
            }

            $propertyDetails = $this->propertyDetailsModel->like('property_type', $propertyType)->findAll();
            return $this->successResponse($propertyDetails, 'Property details for type ' . $propertyType . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve property details: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get property details by financial year
     */
    public function getByFinancialYear($financialYear = null)
    {
        try {
            if (!$financialYear) {
                return $this->errorResponse('Financial year is required', 400);
            }

            $propertyDetails = $this->propertyDetailsModel->where('financial_year', $financialYear)->findAll();
            return $this->successResponse($propertyDetails, 'Property details for financial year ' . $financialYear . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve property details: ' . $e->getMessage(), 500);
        }
    }
}
