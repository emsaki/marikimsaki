@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="page-hero section">
    <div class="section-inner">
        <p class="eyebrow">About</p>
        <h1>Full-stack development for serious operational systems.</h1>
        <p>I work across backend logic, database design, frontend workflows, and integrations, with a focus on systems people use every day.</p>
    </div>
</section>

<section class="section">
    <div class="section-inner about-grid">
        <div class="content-panel">
            <h2>What I Specialize In</h2>
            <p>Laravel applications, PostgreSQL and MySQL databases, API integrations, queue processing, DataTables interfaces, and deployment workflows using Nginx and Linux.</p>
            <p>My strongest work is where business rules matter: payroll records, SLA escalation, compliance reporting, and data-heavy dashboards.</p>
        </div>
        <div class="timeline-panel">
            <article><span>01</span><p>Understand the workflow and business rules.</p></article>
            <article><span>02</span><p>Build clear data models and resilient services.</p></article>
            <article><span>03</span><p>Ship interfaces that teams can use repeatedly.</p></article>
        </div>
    </div>
</section>

<section class="section muted">
    <div class="section-inner cta-panel">
        <div>
            <p class="eyebrow">How I work</p>
            <h2>Clear requirements, practical delivery, maintainable systems.</h2>
            <p>Every project is shaped around the people using it, the data behind it, and the business rules it must protect.</p>
        </div>
        <a class="button secondary" href="{{ route('projects') }}">See related work</a>
    </div>
</section>
@endsection
