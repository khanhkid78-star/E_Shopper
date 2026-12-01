
@extends('admin_layout')

@section('title', 'Thêm thương hiệu sản phẩm')

@section('admin_content')

<div class="row">

    <div class="col-lg-12">

        <section class="panel">

            <header class="panel-heading">
                Thêm thương hiệu sản phẩm
            </header>

            <div class="panel-body">

                <div class="position-center">

                    <!-- Thông báo thành công -->
                    @if(session('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                    @endif

                    <!-- Thông báo lỗi -->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- FORM THÊM THƯƠNG HIỆU -->
                    <form role="form"
                          action="{{ url('/save-brand-product') }}"
                          method="POST">

                        @csrf

                        <!-- Tên thương hiệu -->
                        <div class="form-group">

                            <label>Tên thương hiệu</label>

                            <input type="text"
                                   name="brand_product_name"
                                   class="form-control"
                                   placeholder="Tên thương hiệu"
                                   value="{{ old('brand_product_name') }}"
                                   required>

                        </div>

                        <!-- Slug -->
                        <div class="form-group">

                            <label>Slug</label>

                            <input type="text"
                                   name="brand_slug"
                                   class="form-control"
                                   placeholder="Ví dụ: nike"
                                   value="{{ old('brand_slug') }}"
                                   required>

                        </div>

                        <!-- Mô tả -->
                        <div class="form-group">

                            <label>Mô tả thương hiệu</label>

                            <textarea
                                style="resize: none"
                                rows="5"
                                class="form-control"
                                name="brand_product_desc"
                                placeholder="Mô tả thương hiệu"
                                required>{{ old('brand_product_desc') }}</textarea>

                        </div>

                        <!-- Trạng thái -->
                        <div class="form-group">

                            <label>Hiển thị</label>

                            <select name="brand_product_status"
                                    class="form-control input-sm m-bot15">

                                <option value="0"
                                    {{ old('brand_product_status', '0') == '0' ? 'selected' : '' }}>
                                    Ẩn
                                </option>

                                <option value="1"
                                    {{ old('brand_product_status') == '1' ? 'selected' : '' }}>
                                    Hiển thị
                                </option>

                            </select>

                        </div>

                        <!-- Nút thêm -->
                        <button type="submit"
                                name="add_brand_product"
                                class="btn btn-info">

                            Thêm thương hiệu

                        </button>

                    </form>

                </div>

            </div>

        </section>

    </div>

</div>

@endsection
