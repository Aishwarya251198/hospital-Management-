@php

$mainmenu = 'Products';

$submenu = 'Add Product';

@endphp

@extends('admin/admin_layout')



@section('container')





    <div class="row">

        <form action="{{ URL::to('admin/updateproducts', $products->id) }}" method="post" enctype="multipart/form-data">

            @csrf

            <div class="col-12">



                <div class="card card-warning">

                    <div class="card-header">

                        <h3 class="card-title">Edit Prouduct</h3>

                    </div>





                    <div class="card-body">





                        <div class="col-md-12">



                            <div class="form-group">

                                <label for="exampleInputEmail1">Product Name</label>

                                <input name="name" value="{{ $products->name }}" type="text" class="form-control"
                                    id="exampleInputEmail1" placeholder="Enter Product name" required>

                                <input name="product_id" value="{{ $products->id }}" type="hidden" class="form-control"
                                    id="product_id">

                            </div>

                            <hr>

                        </div>



                        <div class="col-md-12">

                            <div class="form-group">

                                <label for="category_id">Category :</label>

                                <select name="category_id" id="category_id" class="form-control" required>

                                    <option value="">--Select Category--</option>

                                    @foreach ($categories as $categorie)
                                        <option value="{{ $categorie->id }}"
                                            @if ($products->category_id == $categorie->id) selected @endif>{{ $categorie->name }}
                                        </option>
                                    @endforeach

                                </select>

                                <br />

                            </div>



                            <div class="form-group">

                                <label for="subcategory_id">Sub Category :</label>

                                <select name="subcategory_id" id="subcategory_id" class="form-control" required>

                                    <option value="">--Select Main Category--</option>

                                    @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}"
                                            class='parent-{{ $subcategory->category_id }} subcategory'
                                            @if ($products->subcategory_id == $subcategory->id) selected @endif>
                                            {{ $subcategory->subcategory }}</option>
                                    @endforeach

                                </select>

                            </div>



                            <div class="form-group">

                                <label for="subcategory_id">Brands :</label>

                                <select name="brand_id" class="form-control" required>

                                    <option value="">--Select Brand--</option>

                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}"
                                            @if ($products->brand_id == $brand->id) selected @endif>{{ $brand->brand_name }}
                                        </option>
                                    @endforeach

                                </select><?php ?>

                            </div>



                        </div>



                        <hr>

                        @php

                            $i = 0;

                        @endphp

                        @foreach ($productvariants as $product_variant)
                            @php

                                $i += 1;

                            @endphp

                            <div class="row">

                                <div class="col-md-2">

                                    <div class="form-group packate_div">

                                        <label for="exampleInputEmail1">Measurement</label>

                                        <input type="text" class="form-control"
                                            value="{{ $product_variant->measurement }}" name="measurement[]" required />

                                        <input type="hidden" name="productvariant_id[]" value="{{ $product_variant->id }}">

                                    </div>

                                </div>

                                <div class="col-md-1">

                                    <div class="form-group packate_div">

                                        <label for="unit">Unit:</label>

                                        <select class="form-control" name="measurement_unit_id[]">

                                            @foreach ($units as $unit)
                                                <option value="{{ $unit->id }}"
                                                    @if ($product_variant->measurement_unit_id == $unit->id) selected @endif>{{ $unit->name }}
                                                </option>
                                            @endforeach



                                        </select>

                                    </div>

                                </div>

                                <div class="col-md-2">

                                    <div class="form-group packate_div">

                                        <label for="price">Price (₹):</label>
                                        <input type="number" class="form-control" value="{{ $product_variant->price }}"
                                            name="price[]" id="packate_price" required="" {{-- onchange="return this.value = parseFloat(this.value).toFixed(2);" --}} name="pr"
                                            id="pr" />

                                    </div>

                                </div>



                                <div class="col-md-2">

                                    <div class="form-group packate_div">

                                        <label for="price">Quantity</label>
                                        <input type="text" class="form-control" value="{{ $product_variant->qty }}"
                                            name="qty[]" id="qty" required />

                                    </div>

                                </div>

                                <div class="col-md-2">

                                    <div class="form-group packate_div">

                                        <label for="discounted_price">Discounted Price(₹):</label>

                                        <input type="number" class="form-control"
                                            value="{{ $product_variant->discounted_price }}" name="discounted_price[]"
                                            id="discounted_price" required="" {{-- onchange="return this.value = parseFloat(this.value).toFixed(2);" --}} name="cr" id="cr" />

                                    </div>

                                </div>

                                <div class="col-md-1">

                                    <div class="form-group packate_div">

                                        <label for="qty">Stock:</label>

                                        <input type="text" value="{{ $product_variant->stock }}" class="form-control"
                                            name="stock[]" required />

                                    </div>

                                </div>

                                <div class="col-md-1">

                                    <div class="form-group packate_div">

                                        <label for="unit">Unit:</label>

                                        <select class="form-control" name="stock_unit_id[]">

                                            @foreach ($units as $unit)
                                                <option value="{{ $unit->id }}"
                                                    @if ($product_variant->stock_unit_id == $unit->id) selected @endif>{{ $unit->name }}
                                                </option>
                                            @endforeach



                                        </select>

                                    </div>

                                </div>

                                <div class="col-md-2">

                                    <div class="form-group packate_div">

                                        <label for="qty">Status:</label>

                                        <select name="isavailable[]" class="form-control" required>



                                            @if ($product_variant->isavailable == 'Available')
                                                <option value="Available" selected>Available</option>

                                                <option value="Sold Out">Sold Out</option>
                                            @endif

                                            @if ($product_variant->isavailable == 'Sold Out')
                                                <option value="Available" selected>Available</option>

                                                <option value="Sold Out" selected>Sold Out</option>
                                            @endif



                                        </select>

                                    </div>

                                </div>

                                <div class="col-md-1">

                                    <label>Variation</label>

                                    @if ($i == 1)
                                        <a id="add_packate_variation" title="Add variation of product"
                                            style="cursor: pointer;"><i class="fas fa-plus-square fa-2x"></i></a>
                                    @else
                                        &nbsp; <a class="remove_variant" id="{{ $product_variant->id }}"
                                            title="Add variation of product" style="cursor: pointer; color:red;"><i
                                                class="fas fa-trash fa-2x"></i></a>
                                    @endif



                                </div>



                                <div id="variations">

                                </div>

                                <hr>



                            </div>
                        @endforeach

                        <hr>



                        <div class="form-group">

                            <label for="image">Main Image :&nbsp;&nbsp;&nbsp;*Please choose square image of larger than
                                350px*350px & smaller than 550px*550px.</label>

                            <br><input type="file" name="image" accept="image/*" onchange="loadImg()" id="image"
                                @if (empty($products->image)) required @endif>

                            <br>



                            <div>

                                <a href="{{ asset('uploads/products/' . $products->image) }}" data-toggle="lightbox">

                                    <img src="{{ asset('uploads/products/' . $products->image) }}" id="frame"
                                        class="m-3" height="200" /></a>

                            </div>



                        </div>

                        <div class="form-group">

                            <label for="other_images">Other Images of the Product: *Please choose square image of larger
                                than 350px*350px & smaller than 550px*550px.</label>

                            <br><input type="file" name="other_images[]" accept="image/*" id="other_images" multiple>

                            <br>





                            @if (!empty($otherimage))
                                @php

                                    $i = 0;

                                @endphp

                                <div class="row">



                                    @foreach ($otherimage as $key => $item)
                                        <div class="img-wrap col-sm">

                                            <span id="{{ $key }}" class="removeotherimage close">&times;</span>



                                            <a href="{{ asset('uploads/products/' . $item) }}" data-toggle="lightbox">

                                                <img src="{{ asset('uploads/products/' . $item) }}" id="frame"
                                                    class="m-3" height="100" /></a>

                                        </div>
                                    @endforeach



                                    <style>
                                        .img-wrap {

                                            position: relative;



                                        }

                                        .img-wrap .close {

                                            position: absolute;

                                            top: 2px;

                                            right: 2px;

                                            z-index: 100;

                                            cursor: pointer;



                                        }

                                    </style>



                                </div>
                            @endif

                        </div>



                        <hr>





                        <div class="form-group">



                            <h5> Descripton: </h5> <br>





                            <div class="col-md-12">



                                <textarea name="description" id="summernote">

                        {{ $products->description }}

                      </textarea>



                            </div>

                        </div>





                        <div class="form-group">



                            <h5>Short Descripton: </h5> <br>





                            <div class="col-md-12">



                                <textarea name="short_desc" id="short_desc">

                            {{ $products->short_desc }}

                          </textarea>



                            </div>

                        </div>



                    </div>







                    <div class="card-footer">

                        <button type="submit" class="btn btn-primary">Update </button>

                        <a href="{{ URL::to('admin/manageproduct') }}" type="reset" class="btn btn-warning">Back </a>

                    </div>







                </div>



        </form>

    </div>









@endsection





@section('jquery')
    <script>
        $(document).on('click', '.removeotherimage', function() {



            if (confirm('Are you sure? Want to delete this image')) {

                var item = $(this).attr('id');

                var productid = $('#product_id').val();

                // id = $('#product_variant_id').val();

                // var id = $(this).closest('div.row').find("input[id='product_variant_id']").val();

                $.ajax({

                    url: 'otherimage/' + item + '/' + productid,

                    type: "get",

                    success: function(result) {

                        if (!result.error) {

                            // $(this).closest('.row').remove();

                            location.reload();

                        } else {

                            alert(result.message);

                        }





                    }

                });

            }



        });
    </script>





    <script>
        $('#add_packate_variation').on('click', function() {

            html =
                '<div class="row"><div class="col-md-2"><div class="form-group"><label for="measurement">Measurement</label>'

                +
                '<input type="text" class="form-control" name="measurement[]" required="">' +
                '<input type="hidden" name="productvariant_id[]" >' + '</div></div>'

                +
                '<div class="col-md-1"><div class="form-group">'

                +
                '<label for="measurement_unit">Unit</label><select class="form-control" name="measurement_unit_id[]">'

                +
                @foreach ($units as $unit)
                    '+

                    '<option value="{{ $unit->id }}">'+'{{ $unit->name }}'+'</option>'+

                    '
                @endforeach'

                +
                '</select></div></div>'

                +
                '<div class="col-md-2"><div class="form-group"><label for="price">Price(₹):</label>'

                +
                '<input type="text" class="form-control" name="price[]" required=""></div></div>'

                +
                '<div class="col-md-2"><div class="form-group"><label for="price">Discounted Price(₹):</label>'

                +
                '<input type="text" class="form-control" name="discounted_price[]" /></div></div>'

                +
                '<div class="col-md-1"><div class="form-group"><label for="stock">Stock:</label>'

                +
                '<input type="text" class="form-control" name="stock[]" /></div></div>'

                +
                '<div class="col-md-1"><div class="form-group"><label for="unit">Unit:</label>'

                +
                '<select class="form-control" name="stock_unit_id[]">'

                +
                @foreach ($units as $unit)
                    '+

                    '<option value="{{ $unit->id }}">'+'{{ $unit->name }}'+'</option>'+

                    '
                @endforeach'

                +
                '</select>'

                +
                '</div></div>'

                +
                '<div class="col-md-2"><div class="form-group packate_div"><label for="qty">Status:</label><select name="isavailable[]" class="form-control" required><option value="Available">Available</option><option value="Sold Out">Sold Out</option></select></div></div>'

                +
                '<div class="col-md-1" style="display: grid;"><label>Remove</label><a class="remove_variation text-danger" title="Remove variation of product" style="cursor: pointer;"><i class="fa fa-times fa-2x"></i></a></div>'

                +
                '</div>';



            $('#variations').append(html);

            $('#add_product_form').validate();

        });
    </script>



    <script>
        $(document).on('click', '.remove_variation', function() {

            $(this).closest('.row').remove();

        });
    </script>





    <script>
        $(document).on('click', '.remove_variant', function() {



            if (confirm('Are you sure? Want to delete this row')) {

                var id = $(this).attr('id');

                // id = $('#product_variant_id').val();

                // var id = $(this).closest('div.row').find("input[id='product_variant_id']").val();

                $.ajax({

                    url: 'variantdelete/' + id,

                    type: "get",

                    success: function(result) {

                        if (!result.error) {

                            $(this).closest('.row').remove();

                            location.reload();

                        } else {

                            alert(result.message);

                        }





                    }

                });

            }



        });
    </script>

















    <script>
        $('#category_id').on('change', function() {

            $("#subcategory_id").attr('disabled', false); //enable subcategory select

            $("#subcategory_id").val("");

            $(".subcategory").attr('disabled', true); //disable all category option

            $(".subcategory").hide(); //hide all subcategory option

            $(".parent-" + $(this).val()).attr('disabled', false); //enable subcategory of selected category/parent

            $(".parent-" + $(this).val()).show();

        });
    </script>
@endsection
