<?php

namespace App\Controllers\Api;

use App\Models\UserModel;

class UsersController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Get all users
     */
    public function index()
    {
        try {
            $users = $this->userModel->findAll();
            return $this->successResponse($users, 'Users retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve users: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get user by ID
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('User ID is required', 400);
            }

            $user = $this->userModel->find($id);
            if (!$user) {
                return $this->notFoundResponse('User not found');
            }

            return $this->successResponse($user, 'User retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve user: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Create new user
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'username' => 'required|min_length[3]|max_length[100]|is_unique[users.username]',
                'email' => 'required|valid_email|is_unique[users.email]',
                'full_name' => 'required|min_length[2]|max_length[255]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');

            $userId = $this->userModel->insert($data);
            $user = $this->userModel->find($userId);

            return $this->successResponse($user, 'User created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create user: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update user
     */
    public function update($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('User ID is required', 400);
            }

            $user = $this->userModel->find($id);
            if (!$user) {
                return $this->notFoundResponse('User not found');
            }

            $data = $this->request->getJSON(true);
            
            // Validation
            $rules = [
                'username' => "required|min_length[3]|max_length[100]|is_unique[users.username,id,$id]",
                'email' => "required|valid_email|is_unique[users.email,id,$id]",
                'full_name' => 'required|min_length[2]|max_length[255]'
            ];

            if (!$this->validate($rules)) {
                return $this->validationErrorResponse($this->validator->getErrors());
            }

            $data['updated_at'] = date('Y-m-d H:i:s');

            $this->userModel->update($id, $data);
            $updatedUser = $this->userModel->find($id);

            return $this->successResponse($updatedUser, 'User updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update user: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete user
     */
    public function delete($id = null)
    {
        try {
            if (!$id) {
                return $this->errorResponse('User ID is required', 400);
            }

            $user = $this->userModel->find($id);
            if (!$user) {
                return $this->notFoundResponse('User not found');
            }

            $this->userModel->delete($id);

            return $this->successResponse(null, 'User deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete user: ' . $e->getMessage(), 500);
        }
    }
}
