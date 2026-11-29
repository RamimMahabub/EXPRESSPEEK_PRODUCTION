@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="card-title" style="margin-bottom: 0; border: none;">Add Company</h1>
    <a href="{{ route('companies.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <form action="{{ route('companies.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label" for="name">Company Name *</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>

        <div class="form-group">
            <label class="form-label" for="address">Address</label>
            <textarea name="address" id="address" class="form-control" rows="3"></textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="contact_info">Contact Info</label>
            <input type="text" name="contact_info" id="contact_info" class="form-control">
        </div>

        <button type="submit" class="btn" style="width: 100%;">Save Company</button>
    </form>
</div>
@endsection
