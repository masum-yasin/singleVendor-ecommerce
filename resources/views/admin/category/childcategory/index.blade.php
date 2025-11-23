@extends('layouts.admin')

@section('admin_content')
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Child Category</h1>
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
                <h3 class="card-title">All Child-categories list here</h3>
              </div>
              <!-- /.card-header -->
               <div class="card-body">
    <table id="" class="table table-bordered table-striped table-sm ytable">
        <thead>
            <tr>
                <th>SL</th>
                <th>ChildCategory Name</th>
                <th>Category Name</th>
                <th>SubCategory Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($childCategory as $index => $child)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $child->childcategory_name }}</td>
                    <td>{{ $child->category_name }}</td>
                    <td>{{ $child->subcategory_name }}</td>
                    <td>
                        <!-- Action buttons, like Edit, Delete, etc. -->
                       <a href="javascript:void(0);" data-id="{{ $child->id }}" class="btn btn-warning btn-sm edit">Edit</a>

                       <a href="{{route('childcategory.delete', $child->id)}}" class="btn btn-danger btn-sm delete">Delete</a>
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
        <h5 class="modal-title" id="exampleModalLabel">Add New Child Category</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
     <form action="{{ route('childcategory.store') }}" method="Post" id="add-form">
      @csrf
      <div class="modal-body">
      	  <div class="form-group">
            <label for="category_name">Category/Subcategory </label>
            <select class="form-control" name="subcategory_id" required="">
            	@foreach($category as $row)
                  @php 
                    $subcat=DB::table('subcategories')->where('category_id',$row->id)->get();
                  @endphp
                  <option disabled="" style="color: blue;"
                  >{{ $row->category_name }}</option>
                  @foreach($subcat as $row)
            	        <option value="{{ $row->id }}"> ---- {{ $row->subcategory_name }}</option>
                  @endforeach    
            	@endforeach
            </select>
          </div>
          <div class="form-group">
            <label for="category_name">Child Category Name</label>
            <input type="text" class="form-control"  name="childcategory_name" required="">
            <small id="emailHelp" class="form-text text-muted">This is your childcategory category</small>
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
        <h5 class="modal-title" id="exampleModalLabel">Edit Child Category</h5>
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

<script>
  $(document).ready(function() {
  $('body').on('click', '.edit', function() {
    var id = $(this).data('id');
    $.ajax({
      url: '/childcategory/edit/' + id, // Your route to fetch data
      type: 'GET',
      success: function(data) {
        // Assuming data is the HTML form content
        $('#modal_body').html(data);
        $('#editModal').modal('show'); // Show the modal after data is loaded
      },
      error: function(xhr, status, error) {
        console.error(error);
      }
    });
  });
});

</script>

@endsection