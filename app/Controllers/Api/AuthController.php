<?php

namespace App\Controllers\Api;

use CodeIgniter\Controller;

class AuthController extends Controller
{
    public function token()
    {
        $json     = $this->request->getJSON(true) ?? [];
        $email    = trim($json['email']    ?? '');
        $password = trim($json['password'] ?? '');

        if (! $email || ! $password) {
            return $this->response->setStatusCode(422)
                ->setJSON(['error' => 'email and password are required']);
        }

        $db   = db_connect();
        $user = $db->table('users')
            ->select('users.id, users.fullname, users.username, users.password, roles.name AS role')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->where('users.username', $email)
            ->get()->getRowArray();

        if (! $user || ! password_verify($password, $user['password'])) {
            return $this->response->setStatusCode(401)
                ->setJSON(['error' => 'Invalid credentials']);
        }

        // Revoke any existing tokens for this user
        $db->table('api_tokens')->where('user_id', $user['id'])->delete();

        $token     = bin2hex(random_bytes(32)); // 64-char hex token
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $db->table('api_tokens')->insert([
            'user_id'    => $user['id'],
            'token'      => $token,
            'expires_at' => $expiresAt,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setStatusCode(200)->setJSON([
            'token'      => $token,
            'token_type' => 'Bearer',
            'expires_in' => 3600,
            'user' => [
                'id'    => $user['id'],
                'name'  => $user['fullname'],
                'email' => $user['username'],
                'role'  => $user['role'],
            ],
        ]);
    }
}
