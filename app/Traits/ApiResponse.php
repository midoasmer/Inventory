<?php

namespace App\Traits;

trait ApiResponse
{

    public function successResponse($message = 'Success', $data = [], $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }


    public function errorResponse($message = 'Error', $data = [], $status = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => $data,
        ], $status);
    }
}
