<?php

namespace App\Controllers\Api;

use App\Models\ProductModel;
use CodeIgniter\Controller;

class ProductController extends Controller
{
    protected ProductModel $model;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->model = new ProductModel();
    }

    /** GET /api/v1/products — paginated product feed with variants */
    public function index()
    {
        $perPage  = (int) ($this->request->getGet('per_page') ?? 10);
        $page     = (int) ($this->request->getGet('page')     ?? 1);
        $category = $this->request->getGet('category');
        $offset   = ($page - 1) * $perPage;

        $builder = $this->model->where('is_active', 1);
        if ($category) {
            $builder = $this->model->where('category', $category);
        }

        $total    = $builder->countAllResults(false);
        $products = $builder->orderBy('product_name', 'ASC')->findAll($perPage, $offset);

        // Attach variants to each product
        $db = db_connect();
        foreach ($products as &$p) {
            $p['variants'] = $db->table('product_variants')
                ->where('product_id', $p['id'])
                ->get()->getResultArray();
        }

        return $this->response->setStatusCode(200)->setJSON([
            'data' => $products,
            'meta' => [
                'total'    => $total,
                'per_page' => $perPage,
                'page'     => $page,
                'pages'    => (int) ceil($total / $perPage),
            ],
        ]);
    }

    /** GET /api/v1/products/{id} */
    public function show(int $id)
    {
        $product = $this->model->withVariants($id);

        if (! $product || ! $product['is_active']) {
            return $this->response->setStatusCode(404)
                ->setJSON(['error' => 'Product not found']);
        }

        return $this->response->setStatusCode(200)->setJSON(['data' => $product]);
    }

    /** POST /api/v1/products */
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

    /** PUT /api/v1/products/{id} */
    public function update(int $id)
    {
        if (! $this->model->find($id)) {
            return $this->response->setStatusCode(404)
                ->setJSON(['error' => 'Product not found']);
        }

        $json = $this->request->getJSON(true) ?? [];

        if (! $this->model->update($id, $json)) {
            return $this->response->setStatusCode(422)
                ->setJSON(['errors' => $this->model->errors()]);
        }

        return $this->response->setStatusCode(200)
            ->setJSON(['data' => $this->model->withVariants($id)]);
    }

    /** DELETE /api/v1/products/{id} */
    public function delete(int $id)
    {
        if (! $this->model->find($id)) {
            return $this->response->setStatusCode(404)
                ->setJSON(['error' => 'Product not found']);
        }

        $this->model->delete($id);

        return $this->response->setStatusCode(200)
            ->setJSON(['message' => 'Product deleted successfully']);
    }
}
