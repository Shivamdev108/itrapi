<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class BaseController extends ResourceController
{
    use ResponseTrait;

    protected $format = 'json';

    /**
     * Return a success response
     */
    protected function successResponse($data = null, $message = 'Success', $code = 200)
    {
        return $this->respond([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $code);
    }

    /**
     * Return an error response
     */
    protected function errorResponse($message = 'Error', $code = 400, $data = null)
    {
        return $this->respond([
            'status' => 'error',
            'message' => $message,
            'data' => $data
        ], $code);
    }

    /**
     * Return a not found response
     */
    protected function notFoundResponse($message = 'Resource not found')
    {
        return $this->errorResponse($message, 404);
    }

    /**
     * Return a validation error response
     */
    protected function validationErrorResponse($errors)
    {
        return $this->errorResponse('Validation failed', 422, $errors);
    }
}
