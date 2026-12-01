
@extends('admin_layout')

@section('title', 'Liệt kê thương hiệu sản phẩm')

@section('admin_content')

<div class="table-agile-info">

    <div class="panel panel-default">

        <!-- Tiêu đề -->
        <div class="panel-heading">
            Liệt kê thương hiệu sản phẩm
        </div>

        <div class="panel-body">

            <!-- Thông báo -->
            @if(session('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
            @endif

            <!-- Bảng thương hiệu -->
            <div class="table-responsive">

                <table class="table table-striped b-t b-light">

                    <thead>

                        <tr>
                            <th>Mã thương hiệu</th>
                            <th>Tên thương hiệu</th>
                            <th>Brand Slug</th>
                            <th>Trạng thái</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($all_brand_product as $key => $brand_pro)

                            <tr>

                                <!-- Mã thương hiệu -->
                                <td>
                                    {{ $brand_pro->brand_id }}
                                </td>

                                <!-- Tên thương hiệu -->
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
                                           onclick="return confirm('Bạn có chắc muốn ẩn thương hiệu này?')"
                                           title="Nhấn để ẩn thương hiệu">

                                            <i class="fa fa-thumbs-up text-success"></i>

                                            Hiển thị

                                        </a>

                                    @else

                                        <a href="{{ url('/active-brand-product/'.$brand_pro->brand_id) }}"
                                           onclick="return confirm('Bạn có chắc muốn hiển thị thương hiệu này?')"
                                           title="Nhấn để hiển thị thương hiệu">

                                            <i class="fa fa-thumbs-down text-danger"></i>

                                            Ẩn

                                        </a>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center">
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
