@extends('layouts.app')

@section('title', 'Worthline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Worthline</h1>
        <p>Worthline snapshots what you own and what you owe on one date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Worth</a>
        </div>
        <ul><li><strong>As of</strong> — stored on each Net Worth Tracker record.</li><li><strong>Own</strong> — stored on each Net Worth Tracker record.</li><li><strong>Owe</strong> — stored on each Net Worth Tracker record.</li><li><strong>Note</strong> — stored on each Net Worth Tracker record.</li></ul>
    </div>
</section>
@endsection
