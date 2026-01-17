@extends('backEnd.layouts.master')
@section('title','Product Edit')
@section('css')
<style>
  .increment_btn,
  .remove_btn,
  .btn-warning {
    margin-top: -17px;
    margin-bottom: 10px;
  }
</style>
<link href="{{asset('backEnd/assets/libs/select2/css/select2.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('backEnd/assets/libs/summernote/summernote-lite.min.css')}}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<div class="container-fluid">
  <!-- start page title -->
  <div class="row">
    <div class="col-12">
      <div class="page-title-box">
        <div class="page-title-right">
          <a href="{{route('products.index')}}" class="btn btn-primary rounded-pill">Manage</a>
        </div>
        <h4 class="page-title">Product Edit</h4>
      </div>
    </div>
  </div>
  <!-- end page title -->

  <div class="row justify-content-center">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <form action="{{route('products.update')}}" method="POST" class="row" data-parsley-validate enctype="multipart/form-data" name="editForm">
            @csrf
            <input type="hidden" value="{{$edit_data->id}}" name="id" />

            <!-- Product Name -->
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="name" class="form-label">Product Name *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{$edit_data->name}}" id="name" required />
                @error('name')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            <!-- Category -->
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="category_id" class="form-label">Categories *</label>
                <select class="form-control select2 @error('category_id') is-invalid @enderror" name="category_id" id="category_id" required>
                  <option value="">Select..</option>
                  @foreach($categories as $category)
                  <option value="{{$category->id}}" @if($edit_data->category_id==$category->id) selected @endif>{{$category->name}}</option>
                  @endforeach
                </select>
                @error('category_id')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>


            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="purchase_price" class="form-label">Purchase Price *</label>
                <input type="text" class="form-control @error('purchase_price') is-invalid @enderror" name="purchase_price" value="{{ $edit_data->purchase_price }}" required />
                @error('purchase_price')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="old_price" class="form-label">Old Price</label>
                <input type="text" class="form-control @error('old_price') is-invalid @enderror" name="old_price" value="{{ $edit_data->old_price }}" />
                @error('old_price')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="new_price" class="form-label">New Price *</label>
                <input type="text" class="form-control @error('new_price') is-invalid @enderror" name="new_price" value="{{ $edit_data->new_price }}" required />
                @error('new_price')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                @enderror
              </div>
            </div>



            <!-- Images -->
            <div class="col-sm-6 mb-3">
              <label for="image">Image *</label>
              <div class="input-group control-group increment">
                <input type="file" name="image[]" class="form-control @error('image') is-invalid @enderror" />
                <div class="input-group-btn">
                  <button class="btn btn-success btn-increment" type="button"><i class="fa fa-plus"></i></button>
                </div>
              </div>

              <div class="clone hide" style="display: none;">
                <div class="control-group input-group">
                  <input type="file" name="image[]" class="form-control" />
                  <div class="input-group-btn">
                    <button class="btn btn-danger" type="button"><i class="fa fa-trash"></i></button>
                  </div>
                </div>
              </div>

              <div class="product_img mt-2">
                @foreach($edit_data->images as $image)
                  <div class="d-inline-block position-relative me-2 mb-2">
                    <img src="{{asset($image->image)}}" class="border edit-image" style="width:80px; height:80px;" />
                    <a href="{{route('products.image.destroy',['id'=>$image->id])}}" class="btn btn-xs btn-danger position-absolute top-0 end-0"><i class="mdi mdi-close"></i></a>
                  </div>
                @endforeach
              </div>
            </div>

            <!-- Product Unit & Video -->
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="pro_video" class="form-label">Product Video (Optional)</label>
                <input type="text" class="form-control @error('pro_video') is-invalid @enderror" name="pro_video" value="{{ $edit_data->pro_video }}" />
              </div>
            </div>


            <!-- Product Info, Description, Note -->
            <div class="col-sm-12 mb-3">
              <div class="form-group">
                <label class="form-label">Product Info *</label>
                <textarea name="product_info" rows="6" class="summernote form-control">{{$edit_data->product_info}}</textarea>
              </div>
            </div>

            <div class="col-sm-12 mb-3">
              <div class="form-group">
                <label class="form-label">Description *</label>
                <textarea name="description" rows="6" class="summernote form-control">{{$edit_data->description}}</textarea>
              </div>
            </div>

            <div class="col-sm-12 mb-3">
              <div class="form-group">
                <label class="form-label">Note</label>
                <textarea name="note" rows="6" class="form-control">{{$edit_data->note}}</textarea>
              </div>
            </div>

            <!-- Sold & Status -->
            <div class="col-sm-3 mb-3">
              <div class="form-group">
                <label class="form-label">Sold</label>
                <input type="text" class="form-control" name="sold" value="{{$edit_data->sold}}" />
              </div>
            </div>

            <div class="col-sm-3 mb-3">
              <div class="form-group">
                <label class="d-block">Status</label>
                <label class="switch">
                  <input type="checkbox" name="status" value="1" @if($edit_data->status==1) checked @endif>
                  <span class="slider round"></span>
                </label>
              </div>
            </div>

            <div class="col-sm-3 mb-3">
              <div class="form-group">
                <label class="d-block">Hot Deals</label>
                <label class="switch">
                  <input type="checkbox" name="topsale" value="1" @if($edit_data->topsale==1) checked @endif>
                  <span class="slider round"></span>
                </label>
              </div>
            </div>

            <div class="col-sm-3 mb-3">
              <div class="form-group">
                <label class="d-block">Flash Sales</label>
                <label class="switch">
                  <input type="checkbox" name="flashsale" value="1" @if($edit_data->flashsale==1) checked @endif>
                  <span class="slider round"></span>
                </label>
              </div>
            </div>

            <!-- Submit -->
            <div class="col-sm-12">
              <input type="submit" class="btn btn-success" value="Update" />
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('script')
<script src="{{asset('backEnd/assets/libs/parsleyjs/parsley.min.js')}}"></script>
<script src="{{asset('backEnd/assets/js/pages/form-validation.init.js')}}"></script>
<script src="{{asset('backEnd/assets/libs/select2/js/select2.min.js')}}"></script>
<script src="{{asset('backEnd/assets/js/pages/form-advanced.init.js')}}"></script>
<script src="{{asset('backEnd/assets/libs/summernote/summernote-lite.min.js')}}"></script>

<script>
  $(".summernote").summernote({placeholder:"Enter Your Text Here"});
  $(".select2").select2();

  $(document).ready(function() {
    $(".btn-increment").click(function () {
      var html = $(".clone").html();
      $(".increment").after(html);
    });
    $("body").on("click", ".btn-danger", function () {
      $(this).parents(".control-group").remove();
    });
  });

  // Ajax subcategories
  $("#category_id").on("change", function () {
    var ajaxId = $(this).val();
    if (ajaxId) {
      $.get("{{url('ajax-product-subcategory')}}?category_id=" + ajaxId, function(res) {
        $("#subcategory_id").html('<option value="">Choose...</option>');
        $.each(res, function(key, value) {
          $("#subcategory_id").append('<option value="'+key+'">'+value+'</option>');
        });
      });
    } else $("#subcategory_id").empty();
  });

  // Ajax childcategories
  $("#subcategory_id").on("change", function () {
    var ajaxId = $(this).val();
    if (ajaxId) {
      $.get("{{url('ajax-product-childcategory')}}?subcategory_id=" + ajaxId, function(res) {
        $("#childcategory_id").html('<option value="">Choose...</option>');
        $.each(res, function(key, value) {
          $("#childcategory_id").append('<option value="'+key+'">'+value+'</option>');
        });
      });
    } else $("#childcategory_id").empty();
  });
</script>
@endsection
