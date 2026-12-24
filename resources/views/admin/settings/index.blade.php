@extends('layouts.app')

@section('content')
<div class="container">
    <h1>System Settings</h1>
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')
        <!-- Beispiel-Einstellungen -->
        <div class="mb-3">
            <label for="setting1" class="form-label">Setting 1</label>
            <input type="text" class="form-control" id="setting1" name="setting1" value="{{ old('setting1') }}">
        </div>
        <div class="mb-3">
            <label for="setting2" class="form-label">Setting 2</label>
            <input type="text" class="form-control" id="setting2" name="setting2" value="{{ old('setting2') }}">
        </div>
        <button type="submit" class="btn btn-primary">Update Settings</button>
    </form>
</div>
@endsection
