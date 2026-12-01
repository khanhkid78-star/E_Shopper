
@extends('admin_layout')

@section('title', 'Liệt kê thương hiệu sản phẩm')

@section('admin_content')

<div class="table-agile-info">

    <div class="panel panel-default">

        <div class="panel-heading">
            Liệt kê thương hiệu sản phẩm
        </div>

        <div class="panel-body">

            <!-- Thông báo kết quả -->
            @if(session('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
            @endif

            <!-- Thông báo lỗi -->
            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-striped b-t b-light">

                    <thead>

                        <tr>

                            <th>Mã thương hiệu</th>

                            <th>Tên thương hiệu</th>

                            <th>Brand Slug</th>

                            <th>Trạng thái</th>

                            <th>Thao tác</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($all_brand_product as $key => $brand_pro)

                            <tr>

                                <!-- Mã -->
                                <td>
                                    {{ $brand_pro->brand_id }}
                                </td>

                                <!-- Tên -->
                                <td>
                                    {{ $brand_pro->brand_name }}
                                </td>

                                <!-- Slug -->
                                <td>
                                    {{ $brand_pro->brand_slug }}
                                </td>

                                <!-- Trạng thái -->
                                <td>

                                    @if($brand_pro->brand_status == 1)

                                        <a href="{{ url('/unactive-brand-product/'.$brand_pro->brand_id) }}"
                                           onclick="return confirm('Bạn có chắc muốn ẩn thương hiệu này?')">

                                            <i class="fa fa-thumbs-up text-success"></i>
                                            Hiển thị

                                        </a>

                                    @else

                                        <a href="{{ url('/active-brand-product/'.$brand_pro->brand_id) }}"
                                           onclick="return confirm('Bạn có chắc muốn hiển thị thương hiệu này?')">

                                            <i class="fa fa-thumbs-down text-danger"></i>
                                            Ẩn

                                        </a>

                                    @endif

                                </td>

                                <!-- Thao tác -->
                                <td>

                                    <!-- Sửa -->
                                    <a href="{{ url('/edit-brand-product/'.$brand_pro->brand_id) }}"
                                       title="Sửa thương hiệu"
                                       style="margin-right: 10px;">

                                        <i class="fa fa-pencil-square-o text-success"></i>

                                    </a>

                                    <!-- Xóa -->
                                    <form action="{{ url('/delete-brand-product/'.$brand_pro->brand_id) }}"
                                          method="POST"
                                          style="display: inline;"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa thương hiệu này không?')">

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit"
                                                style="border: none; background: none; padding: 0;"
                                                title="Xóa thương hiệu">

                                            <i class="fa fa-times text-danger"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center">
                                    Chưa có thương hiệu sản phẩm nào!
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
