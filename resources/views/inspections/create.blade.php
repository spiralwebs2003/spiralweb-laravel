@extends('layouts.app')
@section('title', 'Add Inspection')
@section('heading', 'Add Inspection')
@section('content')
<div class="card form-card">
    <form method="POST" action="{{ route('inspections.store') }}">
        @csrf
        @include('inspections._form')
        <div class="form-actions">
            <a href="{{ route('inspections.index') }}" class="button secondary">Cancel</a>
            <button type="submit" class="button primary">Save Inspection</button>
        </div>
    </form>
</div>
@endsection
