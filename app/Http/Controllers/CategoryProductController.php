<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryProductController extends Controller
{
    
    private function AuthLogin()
    {
        $admin_id = session()->get('admin_id');

        if (!$admin_id) {
            return redirect('/admin')
                ->with('message', 'Vui lòng đăng nhập trước!');
        }

        return null;
    }

    public function addCategoryProduct()
    {
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

        return view('admin.add_category_product');
    }

    
    public function saveCategoryProduct(Request $request)
    {
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

        
        $validated = $request->validate([

            'category_product_name' => 'required|string|max:255',

            'slug_category_product' =>
                'required|string|max:255|unique:tbl_category_product,slug_category_product',

            'category_product_desc' => 'required|string',

            'category_product_keywords' => 'required|string|max:255',

            'category_product_status' => 'required|in:0,1',

        ]);

        
        $data = [

            'category_name' =>
                $validated['category_product_name'],

            'category_product_keywords' =>
                $validated['category_product_keywords'],

            'slug_category_product' =>
                $validated['slug_category_product'],

            'category_desc' =>
                $validated['category_product_desc'],

            'category_status' =>
                $validated['category_product_status'],

            'created_at' => now(),

            'updated_at' => now(),

        ];

       
        DB::table('tbl_category_product')->insert($data);

        
        return redirect('/add-category-product')
            ->with('message', 'Thêm danh mục sản phẩm thành công!');

    }

    
    public function allCategoryProduct()
    {
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

    
        $all_category_product = DB::table('tbl_category_product')
            ->orderBy('category_id', 'desc')
            ->get();

        
        return view(
            'admin.all_category_product',
            compact('all_category_product')
        );
    }

    
    public function unactiveCategoryProduct($category_id)
    {
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->update([
                'category_status' => 0,
                'updated_at' => now()
            ]);

        return redirect('/all-category-product')
            ->with('message', 'Đã ẩn danh mục sản phẩm!');
    }

    
    public function activeCategoryProduct($category_id)
    {
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->update([
                'category_status' => 1,
                'updated_at' => now()
            ]);

        return redirect('/all-category-product')
            ->with('message', 'Đã hiển thị danh mục sản phẩm!');
    }
}

