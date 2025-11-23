@extends('layouts.admin')
@section('admin_content')

<div class="content-wrapper">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Review</h1>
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
              <h3 class="card-title">All Customer Reviews</h3>
            </div>
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped table-sm">
                <thead>
                  <tr>
                    <th>SL</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Product Name</th>
                    <th>Review</th>
                    <th>Rating</th>
                    <th>Review Date</th>
                    <th>Review Month</th>
                    <th>Review Year</th>
                    <th>Status</th>
                  
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($reviews as $key => $review)
                  <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $review->user->name ?? 'N/A' }}</td>
                    <td>{{ $review->user->email ?? 'N/A' }}</td>
                    <td>{{ $review->product->name ?? 'N/A' }}</td>
                    <td>{{ Str::limit($review->review, 30) }}</td>
                    <td>
                      @for($i = 1; $i <= 5; $i++)
                        @if($i <= $review->rating)
                          <i class="fas fa-star text-warning"></i>
                        @else
                          <i class="far fa-star text-warning"></i>
                        @endif
                      @endfor
                      ({{ $review->rating }})
                    </td>
                    <td>{{ $review->review_date ?? 'N/A' }}</td>
                    <td>{{ $review->review_month ?? 'N/A' }}</td>
                    <td>{{ $review->review_year ?? 'N/A' }}</td>
                   <td>
    <a href="javascript:void(0)" 
       class="status-toggle badge {{ $review->status == 1 ? 'badge-success' : 'badge-warning' }}" 
       data-id="{{ $review->id }}"
       style="cursor: pointer; text-decoration: none;">
        {{ $review->status == 1 ? 'Approved' : 'Pending' }}
    </a>
</td>
                  
                    <td>
                     
                      <a href="{{ route('review.delete', $review->id) }}" class="btn btn-danger btn-sm" id="delete">
                        <i class="fas fa-trash"></i>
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

<!-- Modal for viewing full review -->
<div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Review Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="modal_body">
        <!-- Content will be loaded here via AJAX -->
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>



<script>
$(document).ready(function() {
    $('body').on('click', '.status-toggle', function() {
        var button = $(this);
        var reviewId = button.data('id');
        
        $.ajax({
            url: "{{ route('review.toggle.status') }}",
            type: "POST",
            data: {
                id: reviewId,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    if (response.new_status == 1) {
                        button.removeClass('badge-warning').addClass('badge-success').text('Approved');
                    } else {
                        button.removeClass('badge-success').addClass('badge-warning').text('Pending');
                    }
                }
            }
        });
    });
});
</script>

@endsection