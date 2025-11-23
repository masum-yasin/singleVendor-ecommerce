@extends('layouts.admin')
@section('admin_content')

<div class="content-wrapper">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Contact Messages</h1>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">All Contact Messages</h3>
            </div>
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped table-sm">
                <thead>
                  <tr>
                    <th>SL</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Received At</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($contact as $key => $row)
                  <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $row->name }}</td>
                    <td>{{ $row->email }}</td>
                    <td>{{ $row->phone }}</td>
                    <td>{{ Str::limit($row->message, 50) }}</td>
                    <td>
                      @if($row->status == 1)
                        <span class="badge badge-success">Seen</span>
                      @else
                        <span class="badge badge-warning">Pending</span>
                      @endif
                    </td>
                    <td>{{ $row->created_at->format('d M Y h:i A') }}</td>
                    <td>
                      
                      <a href="{{ route('contact.delete',$row->id) }}" class="btn btn-danger btn-sm" id="delete"><i class="fas fa-trash"></i></a>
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

<!-- Optional: Modal for viewing message -->
<div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" id="modal_body"></div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
  // Example: load full message in modal
  $('body').on('click', '.view', function() {
    let id = $(this).data('id');
    $.get("contact/view/" + id, function(data) {
      $("#modal_body").html(data);
    });
  });
</script>

@endsection
