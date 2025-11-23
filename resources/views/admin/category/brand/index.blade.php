@extends('layouts.admin')

@section('admin_content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
  .ytable {
    width: 100%;
}

.ytable th {
    background-color: #343a40;
    color: white;
}

.ytable td, .ytable th {
    padding: 12px;
    text-align: center;
    vertical-align: middle;
}

.ytable img {
    max-height: 50px;
    max-width: 100px;
    object-fit: contain;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    line-height: 1.5;
    border-radius: 0.2rem;
}
</style>
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Brand</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <button class="btn btn-primary" data-toggle="modal" data-target="#addModal"> + Add New</button>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
     <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Brand List Here</h3>
              </div>
              <!-- /.card-header -->
               <div class="card-body">
    <table id="brandTable" class="table table-bordered table-striped table-sm ytable">
        <thead class="thead-dark">
            <tr>
                <th>SL</th>
                <th>Brand Name</th>
                <th>Brand Slug</th>
                <th>Brand Logo</th>
                <th>Home Page</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($brands as $key => $item)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $item->brand_name }}</td>
                <td>{{ $item->brand_slug }}</td>
                <td>
                    @if($item->brand_logo)
                    <img src="{{ asset($item->brand_logo) }}" alt="{{ $item->brand_name }}" style="height: 50px;">
                    @else
                    No Image
                    @endif
                </td>
                <td>
                    @if($item->front_page)
                    <span class="badge badge-success">Yes</span>
                    @else
                    <span class="badge badge-secondary">No</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('brand.edit', $item->id) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
	          </div>
	      </div>
	  </div>
	</div>
</section>
</div>

{{-- category insert modal --}}
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add New Brand</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
     <form action="{{ route('brand.store') }}" method="Post" enctype="multipart/form-data" id="add-form">
      @csrf
      <div class="modal-body">
          <div class="form-group">
            <label for="brand-name">Brand Name</label>
            <input type="text" class="form-control"  name="brand_name" required="">
            <small id="emailHelp" class="form-text text-muted">This is your Brand </small>
          </div>
           <div class="form-group">
            <label for="brand-name">Brand Logo</label>
            <input type="file" class="dropify" data-height="140" id="input-file-now" name="brand_logo" required="">
            <small id="emailHelp" class="form-text text-muted">This is your Brand Logo </small>
          </div> 
          <div class="form-group">
            <label for="brand-name">Home Pgae Show</label>
            <select class="form-control" name="front_page">
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
            <small id="emailHelp" class="form-text text-muted">If yes it will be show on your home page </small>
          </div>  
      </div>
      <div class="modal-footer">
        <button type="Submit" class="btn btn-primary"> <span class="d-none"> loading..... </span>  Submit</button>
      </div>
      </form>
    </div>
  </div>
</div>

{{-- edit modal --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Brand</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
     <div id="modal_body">
     		
     </div>	
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script type="text/javascript">
 $('body').on('click','.edit', function(){
    let id=$(this).data('id');
    $.get("brand/edit/"+id, function(data){
         $("#modal_body").html(data);
    });
  });
</script>

@endsection