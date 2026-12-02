@extends('layouts.app')

@section('title', 'Doselog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Doselog</h1>
        <p>Doselog names a medicine, the time it is due, the amount, and whether you took it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Doses</a>
        </div>
        <ul><li><strong>Medicine</strong> — stored on each Medicine Reminder record.</li><li><strong>Due</strong> — stored on each Medicine Reminder record.</li><li><strong>Amount</strong> — stored on each Medicine Reminder record.</li><li><strong>Taken</strong> — stored on each Medicine Reminder record.</li></ul>
    </div>
</section>
@endsection
