@extends('layouts.app')

@section('title', 'Wordjar')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Wordjar</h1>
        <p>Wordjar stores a word, a gloss, an example you wrote, and whether you used it aloud.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Words</a>
        </div>
        <ul><li><strong>Word</strong> — stored on each Vocabulary Builder record.</li><li><strong>Gloss</strong> — stored on each Vocabulary Builder record.</li><li><strong>Your example</strong> — stored on each Vocabulary Builder record.</li><li><strong>Said aloud</strong> — stored on each Vocabulary Builder record.</li></ul>
    </div>
</section>
@endsection
