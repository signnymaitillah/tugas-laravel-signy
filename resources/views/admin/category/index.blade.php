@extends('admin.template')
@section('content')
<div class="row mt-4">
    <div class="col-md-6">
        <h3>Data Category</h3>
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-md-6">
                <form action="{{ route('admin.category.index') }}" method="get">
                    <div class="input-group">
                        <input type="search" name="search" class="form-control">
                        <input type="submit" value="search" class="btn btn-primary">
                    </div>
                </form>
            </div>
            <div class="col-md-6">
                <a href="{{ route('admin.category.create') }}" class="btn btn-success float-end">Tambah Data</a>
        </div>
    </div>
</div>
</div>
<div class="row">
    <div class="col-md-12">
        <hr>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Category</th>
                    <th>Created At</th>
                    <th>Update At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->created_at }}</td>
                        <td>{{ $item->updated_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
