<?php

namespace App\Controllers\Api;

use App\Models\StudentModel;
use CodeIgniter\Controller;

class StudentController extends Controller
{
    protected StudentModel $model;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->model = new StudentModel();
    }

    /** GET /api/v1/students — paginated list */
    public function index()
    {
        $perPage  = (int) ($this->request->getGet('per_page') ?? 10);
        $page     = (int) ($this->request->getGet('page')     ?? 1);
        $offset   = ($page - 1) * $perPage;

        $total    = $this->model->countAll();
        $students = $this->model->orderBy('name', 'ASC')->findAll($perPage, $offset);

        return $this->response->setStatusCode(200)->setJSON([
            'data' => $students,
            'meta' => [
                'total'    => $total,
                'per_page' => $perPage,
                'page'     => $page,
                'pages'    => (int) ceil($total / $perPage),
            ],
        ]);
    }

    /** GET /api/v1/students/{id} */
    public function show(int $id)
    {
        $student = $this->model->find($id);

        if (! $student) {
            return $this->response->setStatusCode(404)
                ->setJSON(['error' => 'Student not found']);
        }

        return $this->response->setStatusCode(200)->setJSON(['data' => $student]);
    }

    /** POST /api/v1/students */
    public function create()
    {
        $json = $this->request->getJSON(true) ?? [];

        if (! $this->model->insert($json)) {
            return $this->response->setStatusCode(422)
                ->setJSON(['errors' => $this->model->errors()]);
        }

        return $this->response->setStatusCode(201)
            ->setJSON(['data' => $this->model->find($this->model->getInsertID())]);
    }

    /** PUT /api/v1/students/{id} */
    public function update(int $id)
    {
        if (! $this->model->find($id)) {
            return $this->response->setStatusCode(404)
                ->setJSON(['error' => 'Student not found']);
        }

        $json = $this->request->getJSON(true) ?? [];

        if (! $this->model->update($id, $json)) {
            return $this->response->setStatusCode(422)
                ->setJSON(['errors' => $this->model->errors()]);
        }

        return $this->response->setStatusCode(200)
            ->setJSON(['data' => $this->model->find($id)]);
    }

    /** DELETE /api/v1/students/{id} */
    public function delete(int $id)
    {
        if (! $this->model->find($id)) {
            return $this->response->setStatusCode(404)
                ->setJSON(['error' => 'Student not found']);
        }

        $this->model->delete($id);

        return $this->response->setStatusCode(200)
            ->setJSON(['message' => 'Student deleted successfully']);
    }
}
