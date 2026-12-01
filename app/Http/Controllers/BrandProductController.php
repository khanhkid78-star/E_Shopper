<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;

class BrandProductController extends Controller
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


    
    public function addBrandProduct()
    {
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

        return view('admin.add_brand_product');
    }


   
    public function saveBrandProduct(Request $request)
    {
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

        
        $validated = $request->validate([

            'brand_product_name' =>
                'required|string|max:255',

            'brand_slug' =>
                'required|string|max:255|unique:tbl_brand,brand_slug',

            'brand_product_desc' =>
                'required|string',

            'brand_product_status' =>
                'required|in:0,1'

        ]);


        $brand = new Brand();

        
        $brand->brand_name =
            $validated['brand_product_name'];

        $brand->brand_slug =
            $validated['brand_slug'];

        $brand->brand_desc =
            $validated['brand_product_desc'];

        $brand->brand_status =
            $validated['brand_product_status'];

        
        $brand->save();

        return redirect('/add-brand-product')
            ->with('message', 'Thêm thương hiệu sản phẩm thành công!');
    }


  
    public function allBrandProduct()
    {
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }
        
        $all_brand_product = Brand::orderBy(
            'brand_id',
            'desc'
        )->get();

    
        return view(
            'admin.all_brand_product',
            compact('all_brand_product')
        );
    }


    
    public function editBrandProduct($brand_product_id)
    {
        
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

        
        $brand = Brand::findOrFail($brand_product_id);

        
        return view('admin.edit_brand_product', compact('brand'));
    }

    public function updateBrandProduct(Request $request, $brand_product_id)
    {
    
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

        
        $brand = Brand::findOrFail($brand_product_id);

    
        $validated = $request->validate([

            'brand_product_name' =>
                'required|string|max:255',

            'brand_slug' =>
                'required|string|max:255|unique:tbl_brand,brand_slug,' . $brand_product_id . ',brand_id',

            'brand_product_desc' =>
                'required|string',

            'brand_product_status' =>
                'required|in:0,1'

        ]);

        
        $brand->brand_name =
            $validated['brand_product_name'];

      
        $brand->brand_slug =
            $validated['brand_slug'];

       
        $brand->brand_desc =
            $validated['brand_product_desc'];

        $brand->brand_status =
            $validated['brand_product_status'];

        
        $brand->save();

        return redirect('/all-brand-product')
            ->with('message', 'Cập nhật thương hiệu sản phẩm thành công!');
    }


    public function deleteBrandProduct($brand_product_id)
    {
        
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

    
        $brand = Brand::findOrFail($brand_product_id);

        
        $brand->delete();

        return redirect('/all-brand-product')
            ->with('message', 'Xóa thương hiệu sản phẩm thành công!');
    }
    
    public function unactiveBrandProduct($brand_product_id)
    {
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

        $brand = Brand::where(
            'brand_id',
            $brand_product_id
        )->firstOrFail();

        $brand->brand_status = 0;

        $brand->save();

        return redirect('/all-brand-product')
            ->with('message', 'Đã ẩn thương hiệu sản phẩm!');
    }


 
    public function activeBrandProduct($brand_product_id)
    {
        $check = $this->AuthLogin();

        if ($check) {
            return $check;
        }

        $brand = Brand::where(
            'brand_id',
            $brand_product_id
        )->firstOrFail();

        $brand->brand_status = 1;

        $brand->save();

        return redirect('/all-brand-product')
            ->with('message', 'Đã hiển thị thương hiệu sản phẩm!');
    }
}
