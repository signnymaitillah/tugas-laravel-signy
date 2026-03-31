@extends('admin.template')
@section('content')
<div class="row mt-4">
    <div class="col-md-12">
        <h3>Tambah Data Products</h3>
    </div>
</div>
<hr>
<div class="row">
    <div class="col-md-12">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <form action="{{ route('admin.products.store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama Products</label>
                <input type="text" name="name" id="name" class="form-control">
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Harga Products</label>
                <input type="text" name="price" id="price" class="form-control">
            </div>
            <div class="mb-3">
                <label for="stock" class="form-label">Stok Products</label>
                <input type="text" name="stock" id="stock" class="form-control">
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Category Products</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="1">1- Electronicts</option>
                    <option value="2">2- Books</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi Products</label>
                <textarea name="description" id="description" class="form-control"></textarea>
            </div>
            <input type="submit" value="Simpan Data" class="btn btn-primary">
        </form>
    </div>
</div>
@endsection
