@extends('layouts.app')
@section('title', 'Add Topic')
@section('heading', 'Add Topic')
@section('content')
<div class="card form-card">
    <form method="POST" action="{{ route('topics.store') }}">
        @csrf
        @include('topics._form')
        <div class="form-actions">
            <a href="{{ route('topics.index') }}" class="button secondary">Cancel</a>
            <button type="submit" class="button primary">Save Topic</button>
        </div>
    </form>
</div>
@endsection
