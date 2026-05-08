@extends('layouts.admin')

@section('title', 'Edit Banner')

@section('content')
    <div class="container-fluid">
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Edit Banner</h4>
            </div>
            <div>
                <a href="{{ route('admin.banner.index') }}" class="btn btn-light">Back</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Input Type</h5>
                    </div><!-- end card header -->

                    <div class="card-body">
                        <form action="{{ route('admin.banner.update', $banner) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $banner->title) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="type" class="form-label">Type</label>
                                        <select class="form-select" id="type" name="type" required>
                                            <option value="image" {{ old('type', $banner->type) === 'image' ? 'selected' : '' }}>Image</option>
                                            <option value="video" {{ old('type', $banner->type) === 'video' ? 'selected' : '' }}>Video</option>
                                        </select>
                                    </div>

                                    <div class="mb-3" id="videoField">
                                        <label for="video_file" class="form-label">Banner Video</label>
                                        <input type="file" id="video_file" name="video_file" class="form-control" accept="video/*">
                                        @if ($banner->video)
                                            <div class="mt-2">
                                                <video controls style="max-width: 220px; height: auto;">
                                                    <source src="{{ asset('storage/'.$banner->video) }}">
                                                </video>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3" id="imageField">
                                        <label for="file_path" class="form-label">Banner Image</label>
                                        <input type="file" id="file_path" name="file_path" class="form-control" accept="image/*">
                                        @if ($banner->file_path)
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/'.$banner->file_path) }}" alt="Banner Image" style="max-width: 180px; height: auto;">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="active" {{ old('status', $banner->status) === 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status', $banner->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <button type="submit" class="btn btn-primary">Update Banner</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const typeEl = document.getElementById('type');
            const imageField = document.getElementById('imageField');
            const videoField = document.getElementById('videoField');

            function toggleFields() {
                const type = typeEl.value;
                imageField.style.display = type === 'video' ? 'none' : '';
                videoField.style.display = type === 'image' ? 'none' : '';
            }

            typeEl.addEventListener('change', toggleFields);
            toggleFields();
        })();
    </script>
@endpush
