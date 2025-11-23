 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Dropify CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css">
  <div class="container mt-4">
        <form action="{{ route('brand.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label for="brand-name" class="form-label">Brand Name</label>
                    <input type="text" class="form-control" id="brand-name" name="brand_name" value="{{ $data->brand_name }}" required>
                    <small id="emailHelp" class="form-text text-muted">This is your Brand</small>
                </div>
                <input type="hidden" name="id" value="{{ $data->id }}">
                <div class="form-group mb-3">
                    <label for="brand-logo" class="form-label">Brand Logo</label>
                    <input type="file" class="dropify" id="brand-logo" name="brand_logo" data-height="140">
                    <input type="hidden" name="old_logo" value="{{ $data->brand_logo }}">
                </div> 
                <div class="form-group mb-3">
                    <label for="home-page-show" class="form-label">Home Page Show</label>
                    <select class="form-control" id="home-page-show" name="front_page">
                        <option value="1" @if($data->front_page==1) selected @endif>Yes</option>
                        <option value="0" @if($data->front_page==0) selected @endif>No</option>
                    </select>
                    <small id="emailHelp" class="form-text text-muted">If yes it will be show on your home page</small>
                </div>  
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <span class="submit-text">Update</span>
                    <span class="d-none loading-text">Loading...</span>
                </button>
            </div>
        </form>
    </div>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Dropify JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script type="text/javascript">
        $(document).ready(function() {
            $('.dropify').dropify();
            
            // Optional: Add loading state to submit button
            $('form').on('submit', function() {
                $(this).find('.submit-text').addClass('d-none');
                $(this).find('.loading-text').removeClass('d-none');
            });
        });
    </script>