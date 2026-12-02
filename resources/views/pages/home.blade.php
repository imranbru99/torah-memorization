@extends('layouts.app')

@section('title', 'Pasukmemory')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Pasukmemory</h1>
        <p>Pasukmemory sets a pasuk to learn, the day you said it cleanly, and the teacher who heard you.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Memory</a></div>
        <ul><li><strong>Pasuk</strong> — recorded on each memory row.</li><li><strong>Clean recitation</strong> — recorded on each memory row.</li><li><strong>Teacher</strong> — recorded on each memory row.</li><li><strong>Attempts</strong> — recorded on each memory row.</li><li><strong>Clean</strong> — recorded on each memory row.</li><li><strong>Parasha</strong> — recorded on each memory row.</li><li><strong>Where you stumbled</strong> — recorded on each memory row.</li></ul>
    </div>
</section>
@endsection
