
@extends('admin_layout')

@section('title', 'Thêm danh mục sản phẩm')

@section('admin_content')

<div class="row">

    <div class="col-lg-12">

        <section class="panel">

            <header class="panel-heading">
                Thêm danh mục sản phẩm
            </header>

            <div class="panel-body">

                <div class="position-center">

                    <!-- Hiển thị thông báo -->
                    @if(session('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                    @endif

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

                    <!-- FORM THÊM DANH MỤC -->
                    <form role="form"
                          action="{{ url('/save-category-product') }}"
                          method="POST">

                        @csrf

                        <!-- Tên danh mục -->
                        <div class="form-group">

                            <label>Tên danh mục</label>

                            <input type="text"
                                   name="category_product_name"
                                   class="form-control"
                                   placeholder="Tên danh mục"
                                   value="{{ old('category_product_name') }}"
                                   required>

                        </div>

                        <!-- Slug -->
                        <div class="form-group">

                            <label>Slug</label>

                            <input type="text"
                                   name="slug_category_product"
                                   class="form-control"
                                   placeholder="Ví dụ: ao-thun-nam"
                                   value="{{ old('slug_category_product') }}"
                                   required>

                        </div>

                        <!-- Mô tả danh mục -->
                        <div class="form-group">

                            <label>Mô tả danh mục</label>

                            <textarea
                                style="resize: none"
                                rows="5"
                                class="form-control"
                                name="category_product_desc"
                                placeholder="Mô tả danh mục"
                                required>{{ old('category_product_desc') }}</textarea>

                        </div>

                        <!-- Từ khóa danh mục -->
                        <div class="form-group">

                            <label>Từ khóa danh mục</label>

                            <textarea
                                style="resize: none"
                                rows="5"
                                class="form-control"
                                name="category_product_keywords"
                                placeholder="Nhập từ khóa danh mục"
                                required>{{ old('category_product_keywords') }}</textarea>

                        </div>

                        <!-- Trạng thái -->
                        <div class="form-group">

                            <label>Hiển thị</label>

                            <select name="category_product_status"
                                    class="form-control input-sm m-bot15">

                                <option value="0"
                                    {{ old('category_product_status', '0') == '0' ? 'selected' : '' }}>
                                    Ẩn
                                </option>

                                <option value="1"
                                    {{ old('category_product_status') == '1' ? 'selected' : '' }}>
                                    Hiển thị
                                </option>

                            </select>

                        </div>

                        <!-- Nút thêm -->
                        <button type="submit"
                                name="add_category_product"
                                class="btn btn-info">

                            Thêm danh mục

                        </button>

                    </form>

                </div>

            </div>

        </section>

    </div>

</div>

@endsection
