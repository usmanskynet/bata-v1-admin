@extends('layouts.admin')

@section('title', 'Add Banner')

@section('content')
    <div class="container-fluid">
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Add Banner</h4>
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
                        <form action="{{ route('admin.banner.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="type" class="form-label">Type</label>
                                        <select class="form-select" id="type" name="type" required>
                                            <option value="" disabled {{ old('type') ? '' : 'selected' }}>Select Type</option>
                                            <option value="image" {{ old('type') === 'image' ? 'selected' : '' }}>Image</option>
                                            <option value="video" {{ old('type') === 'video' ? 'selected' : '' }}>Video</option>
                                        </select>
                                    </div>

                                    <div class="mb-3" id="videoField">
                                        <label for="video_file" class="form-label">Banner Video</label>
                                        <input type="file" id="video_file" name="video_file" class="form-control" accept="video/*">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3" id="imageField">
                                        <label for="file_path" class="form-label">Banner Image</label>
                                        <input type="file" id="file_path" name="file_path" class="form-control" accept="image/*">
                                    </div>

                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <button type="submit" class="btn btn-primary">Save Banner</button>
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
