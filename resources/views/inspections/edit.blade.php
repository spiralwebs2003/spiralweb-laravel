@extends('layouts.app')
@section('title', 'Edit Inspection')
@section('heading', 'Edit Inspection')
@section('content')
<div class="card form-card">
    <form method="POST" action="{{ route('inspections.update', $inspection) }}">
        @csrf
        @method('PUT')
        @include('inspections._form')
        <div class="form-actions">
            <a href="{{ route('inspections.show', $inspection) }}" class="button secondary">Cancel</a>
            <button type="submit" class="button primary">Update Inspection</button>
        </div>
    </form>
</div>
@endsection
