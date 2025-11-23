@extends('layouts.admin')
@section('admin_content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Product</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <a href="{{ route('product.create') }}" class="btn btn-primary">+ Add New</a>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Product List</h3>
                        </div><br>

                        <!-- Filter Form -->
                        <div class="row p-2">
                            <div class="form-group col-3">
                                <label>Category</label>
                                <select class="form-control submitable" name="category_id" id="category_id">
                                    <option value="">All</option>
                                    @foreach($category as $row)
                                        <option value="{{ $row->id }}">{{ $row->category_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-3">
                                <label>Brand</label>
                                <select class="form-control submitable" name="brand_id" id="brand_id">
                                    <option value="">All</option>
                                    @foreach($brand as $row)
                                        <option value="{{ $row->id }}">{{ $row->brand_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-3">
                                <label>Warehouse</label>
                                <select class="form-control submitable" name="warehouse" id="warehouse">
                                    <option value="">All</option>
                                    @foreach($warehouses as $row)
                                        <option value="{{ $row->warehouse_name }}">{{ $row->warehouse_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                           <div class="form-group col-3">
                            <label>Status</label>
                            <select class="form-control submitable" name="status" id="status">
                                <option value="">All</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        </div>

                        <!-- Table -->
                        <div class="card-body">
                            <table class="table table-bordered table-striped table-sm ytable">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Thumbnail</th>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Category</th>
                                        <th>Subcategory</th>
                                        <th>Brand</th>
                                        <th>Featured</th>
                                        <th>Today Deal</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be populated by AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection

@section('scripts')
<script type="text/javascript">
    $(document).ready(function () {

        console.log('Product page script loaded'); // debug

        // DataTables error console e dekhabo, popup dibe na
        $.fn.dataTable.ext.errMode = 'console';

        var table = $('.ytable').DataTable({
            processing: true,
            serverSide: false, // server-side off, ajax diye data ene client e handle
            ajax: {
                url: "{{ route('product.index') }}",
                data: function (d) {
                    d.category_id = $("#category_id").val();
                    d.brand_id    = $("#brand_id").val();
                    d.warehouse   = $("#warehouse").val();
                    d.status      = $("#status").val();
                },
                dataSrc: function (json) {
                    console.log('AJAX response:', json);

                    // Yajra DataTables::of() response normally: { data: [...] , ... }
                    if (json.data) {
                        return json.data;
                    }
                    // jodi direct array ashe, tahole o handle korbo
                    if (Array.isArray(json)) {
                        return json;
                    }
                    return [];
                }
            },
            columns: [
                { data: 'DT_RowIndex',       name: 'DT_RowIndex' },
                { data: 'thumbnail',         name: 'thumbnail' },
                { data: 'name',              name: 'name' },
                { data: 'code',              name: 'code' },
                { data: 'category_name',     name: 'category_name' },
                { data: 'subcategory_name',  name: 'subcategory_name' },
                { data: 'brand_name',        name: 'brand_name' },
                { data: 'featured',          name: 'featured' },
                { data: 'today_deal',        name: 'today_deal' },
                { data: 'status',            name: 'status' },
                { data: 'action',            name: 'action', orderable: true, searchable: true },
            ]
        });

        // Filter change hole table reload
        $('.submitable').on('change', function () {
            console.log('Filter changed. Reloading table...');
            table.ajax.reload();
        });
    });
</script>
@endsection


