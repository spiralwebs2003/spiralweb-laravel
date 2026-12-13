@extends('layouts.app')
@section('title', 'Edit Topic')
@section('heading', 'Edit Topic')
@section('content')
<div class="card form-card">
    <form method="POST" action="{{ route('topics.update', $topic) }}">
        @csrf
        @method('PUT')
        @include('topics._form')
        <div class="form-actions">
            <a href="{{ route('topics.show', $topic) }}" class="button secondary">Cancel</a>
            <button type="submit" class="button primary">Update Topic</button>
        </div>
    </form>
</div>
@endsection
