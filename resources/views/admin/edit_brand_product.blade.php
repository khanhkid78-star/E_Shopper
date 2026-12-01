
@extends('admin_layout')

@section('title', 'Cập nhật thương hiệu sản phẩm')

@section('admin_content')

<div class="row">

    <div class="col-lg-12">

        <section class="panel">

            <header class="panel-heading">
                Cập nhật thương hiệu sản phẩm
            </header>

            <div class="panel-body">

                <div class="position-center">

                    <!-- Hiển thị lỗi validation -->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- FORM CẬP NHẬT -->
                    <form role="form"
                          action="{{ url('/update-brand-product/'.$brand->brand_id) }}"
                          method="POST">

                        @csrf

                        <!-- Tên thương hiệu -->
                        <div class="form-group">

                            <label>Tên thương hiệu</label>

                            <input type="text"
                                   name="brand_product_name"
                                   class="form-control"
                                   value="{{ old('brand_product_name', $brand->brand_name) }}"
                                   required>

                        </div>

                        <!-- Slug -->
                        <div class="form-group">

                            <label>Slug</label>

                            <input type="text"
                                   name="brand_slug"
                                   class="form-control"
                                   value="{{ old('brand_slug', $brand->brand_slug) }}"
                                   required>

                        </div>

                        <!-- Mô tả -->
                        <div class="form-group">

                            <label>Mô tả thương hiệu</label>

                            <textarea
                                style="resize: none"
                                rows="8"
                                class="form-control"
                                name="brand_product_desc"
                                required>{{ old('brand_product_desc', $brand->brand_desc) }}</textarea>

                        </div>

                        <!-- Trạng thái -->
                        <div class="form-group">

                            <label>Hiển thị</label>

                            <select name="brand_product_status"
                                    class="form-control input-sm m-bot15">

                                <option value="1"
                                    {{ old('brand_product_status', $brand->brand_status) == 1 ? 'selected' : '' }}>
                                    Hiển thị
                                </option>

                                <option value="0"
                                    {{ old('brand_product_status', $brand->brand_status) == 0 ? 'selected' : '' }}>
                                    Ẩn
                                </option>

                            </select>

                        </div>

                        <!-- Nút cập nhật -->
                        <button type="submit"
                                name="update_brand_product"
                                class="btn btn-info">

                            Cập nhật thương hiệu

                        </button>

                        <a href="{{ url('/all-brand-product') }}"
                           class="btn btn-default">

                            Quay lại

                        </a>

                    </form>

                </div>

            </div>

        </section>

    </div>

</div>

@endsection
