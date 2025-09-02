<?php

namespace App\Controllers\Api;

use App\Models\ItrFormsModel;

class ItrFormsController extends BaseController
{
    protected $itrFormsModel;

    public function __construct()
    {
        $this->itrFormsModel = new ItrFormsModel();
    }

    /**
     * Get all ITR forms
     */
    public function index()
    {
        try {
            $itrForms = $this->itrFormsModel->findAll();
            return $this->successResponse($itrForms, 'ITR forms retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve ITR forms: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get ITR form by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('ITR form ID is required', 400);
            }

            $itrForm = $this->itrFormsModel->find($id);
            if (!$itrForm) {
                return $this->notFoundResponse('ITR form not found');
            }

            return $this->successResponse($itrForm, 'ITR form retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve ITR form: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new ITR form
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'form_name' => 'required|max_length[50]',
                'form_description' => 'required|max_length[500]',
                'is_active' => 'required|in_list[YES,NO]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $itrFormId = $this->itrFormsModel->insert($data);
            $itrForm = $this->itrFormsModel->find($itrFormId);

            return $this->successResponse($itrForm, 'ITR form created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create ITR form: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update ITR form
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('ITR form ID is required', 400);
            }

            $itrForm = $this->itrFormsModel->find($id);
            if (!$itrForm) {
                return $this->notFoundResponse('ITR form not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'form_name' => 'required|max_length[50]',
                'form_description' => 'required|max_length[500]',
                'is_active' => 'required|in_list[YES,NO]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->itrFormsModel->update($id, $data);
            $updatedItrForm = $this->itrFormsModel->find($id);

            return $this->successResponse($updatedItrForm, 'ITR form updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update ITR form: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete ITR form
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('ITR form ID is required', 400);
            }

            $itrForm = $this->itrFormsModel->find($id);
            if (!$itrForm) {
                return $this->notFoundResponse('ITR form not found');
            }

            $this->itrFormsModel->delete($id);

            return $this->successResponse(null, 'ITR form deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete ITR form: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get ITR forms by status
     */
    public function getByStatus($status = null)
    {
        try {
            if (!$status) {
                return $this->errorResponse('Status is required', 400);
            }

            $itrForms = $this->itrFormsModel->where('is_active', $status)->findAll();
            return $this->successResponse($itrForms, 'ITR forms with status ' . $status . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve ITR forms: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get ITR form by name
     */
    public function getByName($formName = null)
    {
        try {
            if (!$formName) {
                return $this->errorResponse('Form name is required', 400);
            }

            $itrForm = $this->itrFormsModel->where('form_name', $formName)->first();
            if (!$itrForm) {
                return $this->notFoundResponse('ITR form not found');
            }

            return $this->successResponse($itrForm, 'ITR form retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve ITR form: ' . $e->getMessage(), 500);
        }
    }
}
