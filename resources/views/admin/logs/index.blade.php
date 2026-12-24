@extends('layouts.app')

@section('content')
<div class="container">
    <h1>System Logs</h1>
    <p>Hier können Systemlogs angezeigt werden.</p>
    <!-- Beispiel-Darstellung von Logs -->
    @foreach ($logs as $log)
        <div class="log">
            <p>{{ $log['message'] }}</p>
            <p>{{ $log['created_at'] }}</p>
        </div>
    @endforeach
</div>
@endsection
