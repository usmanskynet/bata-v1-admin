@extends('layouts.admin')

@section('title', 'Article Sub Categories')

@push('styles')
    <link href="{{ asset('assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-keytable-bs5/css/keyTable.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-select-bs5/css/select.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <div class="container-fluid">
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Article Sub Categories</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Sub Category Listing</h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="sub-category-datatable" class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        @forelse ($columns as $column)
                                            <th>{{ !empty($idColumn) && strcasecmp($column, $idColumn) === 0 ? 'ID' : $column }}</th>
                                        @empty
                                            <th>No columns found</th>
                                        @endforelse
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            const selector = '#sub-category-datatable';
            if (!$.fn.DataTable || !$(selector).length) {
                return;
            }

            if ($.fn.DataTable.isDataTable(selector)) {
                $(selector).DataTable().destroy();
            }

            $(selector).DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.sub-category.data') }}",
                columns: @json(collect($columns)->map(fn ($column) => ['data' => $column, 'name' => $column])->values()),
                responsive: true,
                autoWidth: false,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']]
            });
        });
    </script>
@endpush
