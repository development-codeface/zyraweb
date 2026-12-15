@extends('layouts.admin')
@section('content')
    @include('admin.blog.partials.post-editor', ['edit' => null])
@endsection