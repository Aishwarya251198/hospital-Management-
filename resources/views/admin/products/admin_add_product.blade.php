@php

$mainmenu = 'Products';

$submenu = 'Add Product';

@endphp

@extends('admin/admin_layout')



@section('container')
    <div class="row">

        <form action="{{ URL::to('admin/addproductinstert') }}" method="post" enctype="multipart/form-data">

            @csrf

            <div class="col-12">



                <div class="card card-warning">

                    <div class="card-header">

                        <h3 class="card-title">Add Prouduct</h3>

                    </div>





                    <div class="card-body">





                        <div class="col-md-12">



                            <div class="form-group">

                                <label for="exampleInputEmail1">Product Name</label>

                                <input name="name" type="text" class="form-control" id="exampleInputEmail1"
                                    placeholder="Enter Product name" required>

                            </div>

                            <hr>

                        </div>



                        <div class="col-md-12">

                            <div class="form-group">

                                <label for="category_id">Category :</label>

                                <select name="category_id" id="category_id" class="form-control" required>

                                    <option value="">--Select Category--</option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach

                                </select>

                                <br />

                            </div>



                            <div class="form-group">
                                <label for="subcategory_id">Sub Category :</label>
                                <select name="subcategory_id" id="subcategory_id" class="form-control" required disabled>
                                    <option value="">--Select Main Category--</option>
                                    @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}"
                                            class='parent-{{ $subcategory->category_id }} subcategory'>
                                            {{ $subcategory->subcategory }}</option>
                                    @endforeach

                                </select>

                            </div>



                            <div class="form-group">
                                <label for="subcategory_id">Brands :</label>
                                <select name="brand_id" class="form-control">
                                    <option value="">--Select Brand--</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
                                    @endforeach
                                </select>

                            </div>



                        </div>



                        <hr>



                        <div class="row">

                            <div class="col-md-2">

                                <div class="form-group packate_div">

                                    <label for="exampleInputEmail1">Measurement</label><input type="text"
                                        class="form-control" name="measurement[]" required />

                                </div>

                            </div>

                            <div class="col-md-1">

                                <div class="form-group packate_div">

                                    <label for="unit">Unit:</label>

                                    <select class="form-control" name="measurement_unit_id[]">

                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                        @endforeach



                                    </select>

                                </div>

                            </div>

                            <div class="col-md-2">

                                <div class="form-group packate_div">

                                    <label for="price">Quantity</label><input type="text" class="form-control"
                                        name="qty[]" id="qty" required />

                                </div>

                            </div>

                            <div class="col-md-2">

                                <div class="form-group packate_div">

                                    <label for="price">Price (₹):</label>
                                    <input type="number" class="form-control"
                                        name="price[]" id="packate_price" required=""
                                        {{-- onchange="return this.value = parseFloat(this.value).toFixed(2);" --}}
                                         name="pr"
                                        id="pr" />

                                </div>

                            </div>

                            <div class="col-md-2">

                                <div class="form-group packate_div">

                                    <label for="discounted_price">Discounted Price(₹):</label>

                                    <input type="number" class="form-control" name="discounted_price[]"
                                        id="discounted_price" required=""
                                        {{-- onchange="return this.value = parseFloat(this.value).toFixed(2);" --}}

                                        name="cr"
                                        id="cr" />

                                </div>

                            </div>

                            <div class="col-md-1">

                                <div class="form-group packate_div">

                                    <label for="qty">Stock:</label>

                                    <input type="text" class="form-control" name="stock[]" required />

                                </div>

                            </div>

                            <div class="col-md-1">

                                <div class="form-group packate_div">

                                    <label for="unit">Unit:</label>

                                    <select class="form-control" name="stock_unit_id[]">

                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                        @endforeach



                                    </select>

                                </div>

                            </div>

                            <div class="col-md-2">

                                <div class="form-group packate_div">

                                    <label for="qty">Status:</label>

                                    <select name="isavailable[]" class="form-control" required>

                                        <option value="Available">Available</option>

                                        <option value="Sold Out">Sold Out</option>

                                    </select>

                                </div>

                            </div>

                            <div class="col-md-1">

                                <label>Variation</label>

                                <a id="add_packate_variation" title="Add variation of product" style="cursor: pointer;"><i
                                        class="fas fa-plus-square fa-2x"></i></a>

                            </div>



                            <div id="variations">

                            </div>

                            <hr>



                        </div>



                        <hr>



                        <div class="form-group">

                            <label for="image">Main Image :&nbsp;&nbsp;&nbsp;*Please choose square image of larger than
                                350px*350px & smaller than 550px*550px.</label>

                            <br><input type="file" name="image" accept="image/*" onchange="loadImg()" id="image" required>

                            <br>





                            <div>

                                <img class="d-none m-3" height="200" id="frame" />

                            </div>



                        </div>

                        <div class="form-group">

                            <label for="other_images">Other Images of the Product: *Please choose square image of larger
                                than 350px*350px & smaller than 550px*550px.</label>

                            <br><input type="file" name="other_images[]" accept="image/*" id="other_images" multiple>

                        </div>



                        <hr>


                        <div class="form-group">

                            <h5> Descripton: </h5> <br>

                            <div class="col-md-12">

                                <textarea name="description" id="summernote">
                                </textarea>

                            </div>

                        </div>

                    </div>





                    <hr>



                    <div class="form-group">



                        <h5>Short Descripton: </h5> <br>





                        <div class="col-md-12">



                            <textarea name="short_desc" id="summernote" rows="6">



                      </textarea>



                        </div>

                    </div>













                    <div class="card-footer">

                        <button type="submit" class="btn btn-primary">Add </button>

                        <button type="reset" class="btn btn-warning">clear </button>

                    </div>







                </div>



        </form>

    </div>
@endsection





@section('jquery')
    <script>
        $('#add_packate_variation').on('click', function() {

            html =
                '<div class="row"><div class="col-md-2"><div class="form-group"><label for="measurement">Measurement</label>'

                +
                '<input type="text" class="form-control" name="measurement[]" required=""></div></div>'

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
                '<div class="col-md-2"><div class="form-group"><label for="price">Quantity:</label>'

                +
                '<input type="text" class="form-control" name="qty[]" required=""></div></div>'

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
