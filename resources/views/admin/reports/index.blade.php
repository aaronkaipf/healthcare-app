@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Reports</h1>
    <p>Hier können Berichte und Statistiken angezeigt werden.</p>
    <!-- Beispiel-Darstellung von Berichten -->
    @foreach ($reports as $report)
        <div class="report">
            <h2>{{ $report['title'] }}</h2>
            <p>{{ $report['content'] }}</p>
        </div>
    @endforeach
</div>
@endsection
