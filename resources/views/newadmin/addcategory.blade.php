@extends('newadmin.admin')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-secondary text-white">
        Add Category
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="/admin/category/store">
            @csrf

            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>

            <button class="btn btn-dark">Save Category</button>
        </form>
    </div>
</div>
@endsection
