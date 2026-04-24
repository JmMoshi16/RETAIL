<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (! $authHeader || ! str_starts_with($authHeader, 'Bearer ')) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['error' => 'Missing or invalid Authorization header']);
        }

        $token = substr($authHeader, 7);
        $db    = db_connect();

        $row = $db->table('api_tokens')
            ->where('token', $token)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->get()->getRowArray();

        if (! $row) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['error' => 'Token invalid or expired']);
        }

        // Expose authenticated user_id to controllers via request attribute
        $request->user_id = (int) $row['user_id'];
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
