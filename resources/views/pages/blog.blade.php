@extends('layouts.app')

@section('title', 'Blog')

@section('content')
<section class="page-hero section">
    <div class="section-inner">
        <p class="eyebrow">Blog</p>
        <h1>Technical notes that build authority.</h1>
        <p>Use this area for practical writeups about Laravel queues, DataTables, API integrations, reporting, and deployment lessons.</p>
    </div>
</section>

<section class="section">
    <div class="section-inner blog-list">
        <article>
            <time>Coming soon</time>
            <h2>Optimizing SLA escalation logic in Laravel queues</h2>
            <p>A practical post idea covering scheduled jobs, retries, and readable business rules.</p>
        </article>
        <article>
            <time>Coming soon</time>
            <h2>Handling large Excel payroll uploads safely</h2>
            <p>A post idea for chunk processing, validation, progress tracking, and failure recovery.</p>
        </article>
        <article>
            <time>Coming soon</time>
            <h2>Integrating ESB APIs with scheduled jobs</h2>
            <p>A useful breakdown of external API sync, logging, and resilience patterns.</p>
        </article>
    </div>
</section>

<section class="section muted">
    <div class="section-inner cta-panel">
        <div>
            <p class="eyebrow">Want a practical writeup?</p>
            <h2>Ask about a Laravel, reporting, or integration topic.</h2>
            <p>If you are evaluating a similar technical decision, send the question and I can point you toward a practical approach.</p>
        </div>
        <a class="button secondary" href="{{ route('contact') }}">Suggest a topic</a>
    </div>
</section>
@endsection
