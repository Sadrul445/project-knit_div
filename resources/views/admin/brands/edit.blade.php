@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Brand</h2>

    <form method="POST" action="{{ route('brands.update', $brand->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Brand Name</label>
            <input type="text" name="brand_name" value="{{ $brand->brand_name }}" class="form-control">
        </div>

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
