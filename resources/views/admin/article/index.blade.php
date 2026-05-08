@extends('layouts.admin')

@section('title', 'Articles')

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
                <h4 class="fs-18 fw-semibold m-0">Articles</h4>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Article Filters</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-2">
                                <label for="article_no" class="form-label">Article No</label>
                                <input type="text" id="article_no" class="form-control" placeholder="Enter article no" {{ empty($articleNoColumn) ? 'disabled' : '' }}>
                            </div>
                            <div class="col-md-2">
                                <label for="category" class="form-label">Category</label>
                                <select id="category" class="form-select" {{ empty($categoryColumn) ? 'disabled' : '' }}>
                                    <option value="">All Categories</option>
                                    @foreach ($categoryOptions as $category)
                                        <option value="{{ $category }}">{{ $category }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="article_profile" class="form-label">Article Profile</label>
                                <select id="article_profile" class="form-select" {{ empty($articleProfileColumn) ? 'disabled' : '' }}>
                                    <option value="">All Profiles</option>
                                    @foreach ($articleProfileOptions as $profile)
                                        <option value="{{ $profile }}">{{ $profile }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="is_active_app" class="form-label">isActiveapp</label>
                                <select id="is_active_app" class="form-select" {{ empty($activeAppColumn) ? 'disabled' : '' }}>
                                    <option value="">All</option>
                                    @foreach ($activeAppOptions as $activeValue)
                                        <option value="{{ $activeValue }}">{{ $activeValue }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="date_range" class="form-label">Date Range</label>
                                <select id="date_range" class="form-select" {{ empty($dateColumn) ? 'disabled' : '' }}>
                                    <option value="">All Time</option>
                                    <option value="today">Today</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                    <option value="custom">Custom Range</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" id="start_date" class="form-control" disabled>
                            </div>
                            <div class="col-md-2">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" id="end_date" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="mt-3 d-flex gap-2">
                            <button type="button" id="applyFilters" class="btn btn-primary">Apply</button>
                            <button type="button" id="resetFilters" class="btn btn-light">Reset</button>
                            <button type="button" id="exportFiltered" class="btn btn-success">Export Data</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Article Listing</h5>
                    </div><!-- end card header -->

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="article-datatable" class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        @forelse ($columns as $column)
                                            <th>{{ $column }}</th>
                                        @empty
                                            <th>No columns found</th>
                                        @endforelse
                                        <th>Action</th>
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
            const selector = '#article-datatable';
            const dataTableColumns = @json(collect($columns)->map(fn ($column) => ['data' => $column, 'name' => $column])->values());
            const articleNoEl = document.getElementById('article_no');
            const categoryEl = document.getElementById('category');
            const articleProfileEl = document.getElementById('article_profile');
            const activeAppEl = document.getElementById('is_active_app');
            const dateRangeEl = document.getElementById('date_range');
            const startDateEl = document.getElementById('start_date');
            const endDateEl = document.getElementById('end_date');
            const applyBtn = document.getElementById('applyFilters');
            const resetBtn = document.getElementById('resetFilters');
            const exportFilteredBtn = document.getElementById('exportFiltered');
            if (!$.fn.DataTable || !$(selector).length) {
                return;
            }

            function toggleCustomRangeFields() {
                const isCustom = dateRangeEl && dateRangeEl.value === 'custom';
                if (!startDateEl || !endDateEl) {
                    return;
                }
                startDateEl.disabled = !isCustom;
                endDateEl.disabled = !isCustom;
                if (!isCustom) {
                    startDateEl.value = '';
                    endDateEl.value = '';
                }
            }

            if (dateRangeEl) {
                dateRangeEl.addEventListener('change', toggleCustomRangeFields);
                toggleCustomRangeFields();
            }

            if ($.fn.DataTable.isDataTable(selector)) {
                $(selector).DataTable().destroy();
            }

            const table = $(selector).DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.article.data') }}",
                    data: function (d) {
                        d.article_no = articleNoEl ? articleNoEl.value : '';
                        d.category = categoryEl ? categoryEl.value : '';
                        d.article_profile = articleProfileEl ? articleProfileEl.value : '';
                        d.is_active_app = activeAppEl ? activeAppEl.value : '';
                        d.date_range = dateRangeEl ? dateRangeEl.value : '';
                        d.start_date = startDateEl ? startDateEl.value : '';
                        d.end_date = endDateEl ? endDateEl.value : '';
                    }
                },
                columns: dataTableColumns.concat([{ data: 'action', name: 'action', orderable: false, searchable: false }]),
                responsive: true,
                autoWidth: false,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']]
            });

            if (applyBtn) {
                applyBtn.addEventListener('click', function () {
                    table.ajax.reload();
                });
            }

            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    if (articleNoEl) articleNoEl.value = '';
                    if (categoryEl) categoryEl.value = '';
                    if (articleProfileEl) articleProfileEl.value = '';
                    if (activeAppEl) activeAppEl.value = '';
                    if (dateRangeEl) dateRangeEl.value = '';
                    if (startDateEl) startDateEl.value = '';
                    if (endDateEl) endDateEl.value = '';
                    toggleCustomRangeFields();
                    table.ajax.reload();
                });
            }

            if (exportFilteredBtn) {
                exportFilteredBtn.addEventListener('click', function () {
                    const params = new URLSearchParams();
                    if (articleNoEl && articleNoEl.value !== '') params.set('article_no', articleNoEl.value);
                    if (categoryEl && categoryEl.value !== '') params.set('category', categoryEl.value);
                    if (articleProfileEl && articleProfileEl.value !== '') params.set('article_profile', articleProfileEl.value);
                    if (activeAppEl && activeAppEl.value !== '') params.set('is_active_app', activeAppEl.value);
                    if (dateRangeEl && dateRangeEl.value !== '') params.set('date_range', dateRangeEl.value);
                    if (startDateEl && startDateEl.value !== '') params.set('start_date', startDateEl.value);
                    if (endDateEl && endDateEl.value !== '') params.set('end_date', endDateEl.value);

                    const url = "{{ route('admin.article.export') }}" + (params.toString() ? ('?' + params.toString()) : '');
                    window.location.href = url;
                });
            }
        });
    </script>
@endpush
