<?php

namespace App\Controllers\Api;

use App\Models\PersonalInfoModel;

class PersonalInfoController extends BaseController
{
    protected $personalInfoModel;

    public function __construct()
    {
        $this->personalInfoModel = new PersonalInfoModel();
    }

    /**
     * Get all personal info records
     */
    public function index()
    {
        try {
            $personalInfo = $this->personalInfoModel->findAll();
            return $this->successResponse($personalInfo, 'Personal info records retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve personal info records: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get personal info by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Personal info ID is required', 400);
            }

            $personalInfo = $this->personalInfoModel->find($id);
            if (!$personalInfo) {
                return $this->notFoundResponse('Personal info record not found');
            }

            return $this->successResponse($personalInfo, 'Personal info record retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve personal info record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new personal info record
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'first_name' => 'required|min_length[2]|max_length[75]',
                'last_name' => 'required|min_length[2]|max_length[75]',
                'pan' => 'required|exact_length[10]',
                'date_of_birth' => 'required|valid_date',
                'employer_category' => 'required|in_list[CGOV,SGOV,PSU,PE,PESG,PEPS,PEO,OTH,NA]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $personalInfoId = $this->personalInfoModel->insert($data);
            $personalInfo = $this->personalInfoModel->find($personalInfoId);

            return $this->successResponse($personalInfo, 'Personal info record created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create personal info record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update personal info record
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Personal info ID is required', 400);
            }

            $personalInfo = $this->personalInfoModel->find($id);
            if (!$personalInfo) {
                return $this->notFoundResponse('Personal info record not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'first_name' => 'required|min_length[2]|max_length[75]',
                'last_name' => 'required|min_length[2]|max_length[75]',
                'pan' => 'required|exact_length[10]',
                'date_of_birth' => 'required|valid_date',
                'employer_category' => 'required|in_list[CGOV,SGOV,PSU,PE,PESG,PEPS,PEO,OTH,NA]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $this->personalInfoModel->update($id, $data);
            $updatedPersonalInfo = $this->personalInfoModel->find($id);

            return $this->successResponse($updatedPersonalInfo, 'Personal info record updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update personal info record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete personal info record
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('Personal info ID is required', 400);
            }

            $personalInfo = $this->personalInfoModel->find($id);
            if (!$personalInfo) {
                return $this->notFoundResponse('Personal info record not found');
            }

            $this->personalInfoModel->delete($id);

            return $this->successResponse(null, 'Personal info record deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete personal info record: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get personal info by PAN
     */
    public function getByPan($pan = null)
    {
        try {
            if (!$pan) {
                return $this->errorResponse('PAN is required', 400);
            }

            $personalInfo = $this->personalInfoModel->where('pan', $pan)->findAll();
            return $this->successResponse($personalInfo, 'Personal info for PAN ' . $pan . ' retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve personal info: ' . $e->getMessage(), 500);
        }
    }
}
