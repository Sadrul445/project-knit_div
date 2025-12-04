@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Style</h2>

    <form method="POST" action="{{ route('styles.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Style No</label>
            <input type="text" name="style_no" class="form-control">
        </div>

        <div class="mb-3">
            <label>Brand</label>
            <select name="brand_id" class="form-control">
                @foreach($brands as $brand)
                <option value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Front Images</label>
            <input type="file" name="front_images[]" multiple class="form-control">
        </div>

        <div class="mb-3">
            <label>Back Images</label>
            <input type="file" name="back_images[]" multiple class="form-control">
        </div>
        <div class="mb-3">
            <label>Challenge Images</label>
            <input type="file" name="challenge_images[]" multiple class="form-control">
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
