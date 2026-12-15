@extends('layouts.admin')
@section('content')
    @include('admin.blog.partials.assets')
    <div class="card blog-admin">
        <div class="card-header">
            <div class="blog-header-copy"><p><i class="fi fi-br-list mr_15_icc"></i>Post List</p><small>Manage the articles published on your blog.</small></div>
            <a class="btn btn-success" href="{{ route('admin.blog.post.create') }}"><i class="fi fi-br-plus-small"></i>Add Post</a>
        </div>
        <div class="card-body">
            @if (session('success'))<div class="alert alert-success blog-success-alert" role="alert">{{ session('success') }}</div>@endif
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" data-blog-table>
                    <thead><tr><th>ID</th><th>Category</th><th>Image</th><th>Title</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse ($blog as $value)
                            <tr data-blog-record>
                                <td>{{ $value->id }}</td>
                                <td>{{ $value->category?->name }}</td>
                                <td>@if ($value->image)<img src="{{ asset($value->image) }}" class="blog-list-image" alt="{{ $value->title }}">@endif</td>
                                <td>{{ $value->title }}</td>
                                <td><div class="action-buttons">
                                    <a class="btn btn-info" href="{{ route('admin.blog.post.edit', $value->id) }}">Edit</a>
                                    <a class="btn btn-secondary" href="{{ $value->frontendUrl() }}" target="_blank" rel="noopener">View</a>
                                    <form action="{{ route('admin.blog.post.destroy', $value->id) }}" method="POST" data-blog-confirm="{{ trans('global.areYouSure') }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="blog-empty">No posts yet. Add your first blog post to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
