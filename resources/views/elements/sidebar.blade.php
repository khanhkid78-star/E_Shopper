<div class="left-sidebar">
						<h2>Category</h2>
						<div class="panel-group category-products" id="accordian"><!--category-productsr-->
							
							<div class="panel-group category-products" id="accordian">
								<!--category-productsr-->

								@isset($category)

									@forelse($category as $key => $cate)

										<div class="panel panel-default">

											<div class="panel-heading">

												<h4 class="panel-title">

													<a href="{{ url('/danh-muc-san-pham/'.$cate->slug_category_product) }}">
														{{ $cate->category_name }}
													</a>

												</h4>

											</div>

										</div>

									@empty

										<div class="panel panel-default">
											<div class="panel-heading">
												Chưa có danh mục sản phẩm nào.
											</div>
										</div>

									@endforelse

								@endisset

							</div>

						</div><!--/category-products-->
					
						
						<div class="brands_products"><!--brands_products-->

							<h2>Thương hiệu sản phẩm</h2>

							<div class="brands-name">

								<ul class="nav nav-pills nav-stacked">

									@isset($brand)

										@forelse($brand as $key => $brand_item)

											<li>

												<a href="{{ url('/thuong-hieu-san-pham/'.$brand_item->brand_slug) }}">

													{{ $brand_item->brand_name }}

												</a>

											</li>

										@empty

											<li>
												<a href="#">
													Chưa có thương hiệu nào.
												</a>
											</li>

										@endforelse

									@endisset

								</ul>

							</div>

						</div><!--/brands_products-->

						
						<div class="price-range"><!--price-range-->
							<h2>Price Range</h2>
							<div class="well text-center">
								 <input type="text" class="span2" value="" data-slider-min="0" data-slider-max="600" data-slider-step="5" data-slider-value="[250,450]" id="sl2" ><br />
								 <b class="pull-left">$ 0</b> <b class="pull-right">$ 600</b>
							</div>
						</div><!--/price-range-->
						
						<div class="shipping text-center"><!--shipping-->
							<img src="{{ asset('frontend/images/home/shipping.jpg') }}" alt="" />
						</div><!--/shipping-->
					
					</div>