<?php

namespace App\Traits;

trait ApiResponse
{
    protected function successResponse($data, $message = 'Success', $code = 200)
    {
        if ($data instanceof AnonymousResourceCollection) {
            $responseData = $data->response()->getData(true);

            return response()->json([
                'success' => 'true',
                'message' => $message,
                'data' => $responseData['data'],
                'links' => $responseData['links'],
                'meta' => $responseData['meta'],
            ], $code);
        }
        return response()->json([
            'success' => 'true',
            'message' => $message,
            'data' => $data
        ], $code);
    }

    protected function errorResponse($message, $code, $data = null)
    {
        return response()->json([
            'success' => 'false',
            'message' => $message,
            'data' => $data
        ], $code);
    }
}