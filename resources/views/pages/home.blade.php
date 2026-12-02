@extends('layouts.app')

@section('title', 'Clientbook')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Taipei</p>
        <h1>Clientbook</h1>
        <p>Clientbook is a client record with a city, a segment, and the year they started.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Clients</a>
        </div>
        <ul><li><strong>Client</strong> — stored on each Client Database record.</li><li><strong>City</strong> — stored on each Client Database record.</li><li><strong>Segment</strong> — stored on each Client Database record.</li><li><strong>Started</strong> — stored on each Client Database record.</li></ul>
    </div>
</section>
@endsection
