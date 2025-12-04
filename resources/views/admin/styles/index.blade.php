@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Styles</h2>
    <a href="{{ route('styles.create') }}" class="btn btn-primary mb-3">Add Style</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Style No</th>
                <th>Brand</th>
                <th>Front Images</th>
                <th>Back Images</th>
                <th>Challenge Images</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($styles as $style)
            <tr>
                <td>{{ $style->style_no }}</td>
                <td>{{ $style->brand->brand_name }}</td>
                <td>
                    @foreach ($style->front_images as $img)
                        <img src="/storage/{{ $img }}" width="60">
                    @endforeach
                </td>
                <td>
                    @foreach ($style->back_images as $img)
                        <img src="/storage/{{ $img }}" width="60">
                    @endforeach
                </td>
                <td>
                    @foreach ($style->challenge_images as $img)
                        <img src="/storage/{{ $img }}" width="60">
                    @endforeach
                </td>
                <td>
                    <a class="btn btn-warning btn-sm" href="{{ route('styles.edit',$style->id) }}">Edit</a>
                    <form action="{{ route('styles.destroy',$style->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
