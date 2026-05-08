@extends('layouts.admin')

@section('title', 'View Article')

@section('content')
    <div class="container-fluid">
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">View Article</h4>
            </div>
            <div>
                <a href="{{ route('admin.article.index') }}" class="btn btn-light">Back</a>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Article Details</h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <tbody>
                                    @foreach ($article->getAttributes() as $column => $value)
                                        <tr>
                                            <th style="width: 260px;">{{ strcasecmp($column, (string) $idColumn) === 0 ? 'ID' : $column }}</th>
                                            <td>{{ $value === null || $value === '' ? '-' : $value }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
