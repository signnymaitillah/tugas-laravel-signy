@extends('admin.template')
@section('content')
<div class="row mt-4">
    <div class="col-md-6">
        <h3>Data Products</h3>
    </div>
    <div class="col-md-6">
        <div class="row">
            <div class="col-md-6">
                <form action="{{ route('admin.products.index') }}" method="get">
                    <div class="input-group">
                        <input type="search" name="search" class="form-control">
                        <input type="submit" value="search" class="btn btn-primary">
                    </div>
                </form>
            </div>
            <div class="col-md-6">
                <a href="{{ route('admin.products.create') }}" class="btn btn-success float-end">Tambah Products</a>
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
                    <th>Nama Products</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th>Update At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>Rp {{ number_format($item->price) }}</td>
                    <td>{{ $item->stock }}</td>
                    <td>{{ $item->category_id }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->created_at }}</td>
                    <td>{{ $item->updated_at }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

