<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\ProductVariantModel;

class ProductController extends BaseController
{
    protected ProductModel        $productModel;
    protected ProductVariantModel $variantModel;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->productModel = new ProductModel();
        $this->variantModel = new ProductVariantModel();
    }

    /** GET /products — paginated product list */
    public function index()
    {
        return view('products/index', array_merge($this->data, [
            'title'    => 'Product Catalog',
            'products' => $this->productModel->paginate(10),
            'pager'    => $this->productModel->pager,
        ]));
    }

    /** GET /products/{id} — product detail with variants */
    public function show(int $id)
    {
        $product = $this->productModel->withVariants($id);
        if (! $product) {
            session()->setFlashdata('notif_error', 'Product not found.');
            return redirect()->to('/products');
        }

        return view('products/show', array_merge($this->data, [
            'title'   => $product['product_name'],
            'product' => $product,
        ]));
    }

    /** GET /products/create */
    public function create()
    {
        return view('products/create', array_merge($this->data, ['title' => 'Add Product']));
    }

    /** POST /products/store */
    public function store()
    {
        $data = [
            'product_name' => $this->request->getPost('product_name'),
            'sku'          => strtoupper(trim($this->request->getPost('sku'))),
            'category'     => $this->request->getPost('category'),
            'brand'        => $this->request->getPost('brand'),
            'description'  => $this->request->getPost('description'),
            'base_price'   => $this->request->getPost('base_price'),
            'is_active'    => 1,
        ];

        // Handle image upload
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $newName = 'product_' . time() . '.' . $file->getExtension();
            $file->move(FCPATH . 'uploads/products/', $newName);
            $data['image'] = $newName;
        }

        if (! $this->productModel->insert($data)) {
            session()->setFlashdata('notif_error', implode('<br>', $this->productModel->errors()));
            return redirect()->back()->withInput();
        }

        session()->setFlashdata('notif_success', 'Product added successfully.');
        return redirect()->to('/products');
    }

    /** GET /products/edit/{id} */
    public function edit(int $id)
    {
        $product = $this->productModel->withVariants($id);
        if (! $product) {
            session()->setFlashdata('notif_error', 'Product not found.');
            return redirect()->to('/products');
        }

        return view('products/edit', array_merge($this->data, [
            'title'   => 'Edit Product',
            'product' => $product,
        ]));
    }

    /** POST /products/update/{id} */
    public function update(int $id)
    {
        $product = $this->productModel->find($id);
        if (! $product) {
            session()->setFlashdata('notif_error', 'Product not found.');
            return redirect()->to('/products');
        }

        $data = [
            'product_name' => $this->request->getPost('product_name'),
            'sku'          => strtoupper(trim($this->request->getPost('sku'))),
            'category'     => $this->request->getPost('category'),
            'brand'        => $this->request->getPost('brand'),
            'description'  => $this->request->getPost('description'),
            'base_price'   => $this->request->getPost('base_price'),
            'is_active'    => $this->request->getPost('is_active') ?? 1,
        ];

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            if (! empty($product['image'])) {
                $old = FCPATH . 'uploads/products/' . $product['image'];
                if (file_exists($old)) unlink($old);
            }
            $newName = 'product_' . time() . '.' . $file->getExtension();
            $file->move(FCPATH . 'uploads/products/', $newName);
            $data['image'] = $newName;
        }

        if (! $this->productModel->update($id, $data)) {
            session()->setFlashdata('notif_error', implode('<br>', $this->productModel->errors()));
            return redirect()->back()->withInput();
        }

        session()->setFlashdata('notif_success', 'Product updated successfully.');
        return redirect()->to('/products');
    }

    /** POST /products/delete/{id} */
    public function delete(int $id)
    {
        $product = $this->productModel->find($id);
        if ($product && ! empty($product['image'])) {
            $old = FCPATH . 'uploads/products/' . $product['image'];
            if (file_exists($old)) unlink($old);
        }
        $this->productModel->delete($id);
        session()->setFlashdata('notif_success', 'Product deleted.');
        return redirect()->to('/products');
    }

    // ── Variant sub-actions ───────────────────────────────────────────────────

    /** POST /products/{id}/variants/store */
    public function storeVariant(int $productId)
    {
        $data = [
            'product_id' => $productId,
            'size'       => $this->request->getPost('size'),
            'color'      => $this->request->getPost('color'),
            'stock'      => $this->request->getPost('stock'),
            'price'      => $this->request->getPost('price'),
        ];

        if (! $this->variantModel->insert($data)) {
            session()->setFlashdata('notif_error', implode('<br>', $this->variantModel->errors()));
        } else {
            session()->setFlashdata('notif_success', 'Variant added.');
        }

        return redirect()->to('/products/edit/' . $productId);
    }

    /** POST /products/variants/delete/{variantId} */
    public function deleteVariant(int $variantId)
    {
        $variant = $this->variantModel->find($variantId);
        $this->variantModel->delete($variantId);
        session()->setFlashdata('notif_success', 'Variant removed.');
        return redirect()->to('/products/edit/' . ($variant['product_id'] ?? ''));
    }
}
