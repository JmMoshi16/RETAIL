<?php

namespace App\Controllers;

use App\Models\ProductModel;

class StaffController extends BaseController
{
    public function dashboard()
    {
        $productModel = new ProductModel();

        return view('pages/staff_dashboard', array_merge($this->data, [
            'title'    => 'Staff Dashboard',
            'products' => $productModel->where('is_active', 1)->paginate(12),
            'pager'    => $productModel->pager,
        ]));
    }
}
