
@extends('admin_layout')

@section('title', 'Liệt kê danh mục sản phẩm')

@section('admin_content')

<div class="table-agile-info">

    <div class="panel panel-default">

        <!-- Tiêu đề -->
        <div class="panel-heading">
            Liệt kê danh mục sản phẩm
        </div>

        <div class="panel-body">

            <!-- Thông báo -->
            @if(session('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
            @endif

            <!-- Bảng danh mục -->
            <div class="table-responsive">

                <table class="table table-striped b-t b-light">

                    <thead>
                        <tr>
                            <th>Mã danh mục</th>
                            <th>Tên danh mục</th>
                            <th>Slug</th>
                            <th>Từ khóa</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($all_category_product as $key => $cate_pro)

                            <tr>

                                <!-- Mã danh mục -->
                                <td>
                                    {{ $cate_pro->category_id }}
                                </td>

                                <!-- Tên danh mục -->
                                <td>
                                    {{ $cate_pro->category_name }}
                                </td>

                                <!-- Slug -->
                                <td>
                                    {{ $cate_pro->slug_category_product }}
                                </td>

                                <!-- Từ khóa -->
                                <td>
                                    {{ $cate_pro->category_product_keywords }}
                                </td>

                                <!-- Trạng thái -->
                                <td>

                                    @if($cate_pro->category_status == 1)

                                        <a href="{{ url('/unactive-category-product/'.$cate_pro->category_id) }}"
                                           onclick="return confirm('Bạn có chắc muốn ẩn danh mục này?')"
                                           title="Nhấn để ẩn danh mục">

                                            <i class="fa fa-thumbs-up text-success"></i>

                                            Hiển thị

                                        </a>

                                    @else

                                        <a href="{{ url('/active-category-product/'.$cate_pro->category_id) }}"
                                           onclick="return confirm('Bạn có chắc muốn hiển thị danh mục này?')"
                                           title="Nhấn để hiển thị danh mục">

                                            <i class="fa fa-thumbs-down text-danger"></i>

                                            Ẩn

                                        </a>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    Chưa có danh mục sản phẩm nào!
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
