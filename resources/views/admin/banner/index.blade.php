@extends('layouts.admin')

@section('title', 'Banners')

@section('content')
    <div class="container-fluid">
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Banners</h4>
            </div>
            <div>
                <a href="{{ route('admin.banner.create') }}" class="btn btn-primary">Add Banner</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success" id="bannerSuccessAlert">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Banner Listing</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Media</th>
                                        <th>Status</th>
                                        <th width="150">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($banners as $banner)
                                        <tr>
                                            <td>{{ $banner->id }}</td>
                                            <td>{{ $banner->title ?? '-' }}</td>
                                            <td>{{ ucfirst((string) $banner->type) }}</td>
                                            <td>
                                                @if ($banner->type === 'image' && $banner->file_path)
                                                    <img src="{{ asset('storage/'.$banner->file_path) }}" alt="Banner Image" style="max-width: 120px; height: auto;">
                                                @elseif ($banner->type === 'video' && $banner->video)
                                                    <video controls style="max-width: 180px; height: auto;">
                                                        <source src="{{ asset('storage/'.$banner->video) }}">
                                                    </video>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $banner->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ ucfirst((string) $banner->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.banner.edit', $banner) }}" class="btn btn-sm btn-info">Edit</a>
                                                <form action="{{ route('admin.banner.destroy', $banner) }}" method="POST" class="d-inline js-banner-delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No banners found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        (function () {
            const successAlert = document.getElementById('bannerSuccessAlert');
            if (!successAlert) {
                return;
            }

            setTimeout(function () {
                successAlert.remove();
            }, 5000);
        })();

        (function () {
            const deleteForms = document.querySelectorAll('.js-banner-delete-form');
            if (!deleteForms.length) {
                return;
            }

            deleteForms.forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (form.dataset.confirmed === '1') {
                        return;
                    }

                    event.preventDefault();

                    const proceedDelete = function () {
                        form.dataset.confirmed = '1';
                        form.submit();
                    };

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Delete banner?',
                            text: 'This action cannot be undone.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes, delete it',
                            cancelButtonText: 'Cancel'
                        }).then(function (result) {
                            if (result.isConfirmed) {
                                proceedDelete();
                            }
                        });
                    } else if (confirm('Delete this banner?')) {
                        proceedDelete();
                    }
                });
            });
        })();
    </script>
@endpush
