@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<section class="page-hero section">
    <div class="section-inner">
        <p class="eyebrow">Projects</p>
        <h1>Project showcases for portfolio and client review.</h1>
        <p>Selected examples of backend-heavy systems with clear workflows, reporting needs, and operational value.</p>
    </div>
</section>

<section class="section">
    <div class="section-inner card-grid">
        <article class="project-card">
            <span>Laravel + PostgreSQL</span>
            <h2>Payroll System</h2>
            <p>Handles employee contributions, arrears tracking, uploads, validation, and operational reporting.</p>
            <div class="tag-row"><b>Uploads</b><b>Reports</b><b>Validation</b></div>
            <a href="{{ route('contact') }}">Request details</a>
        </article>
        <article class="project-card">
            <span>Queues + SLA Rules</span>
            <h2>HDMS / SLA System</h2>
            <p>Tracks requests, measures SLA timelines, and triggers escalation workflows for responsible teams.</p>
            <div class="tag-row"><b>Queues</b><b>Escalation</b><b>Metrics</b></div>
            <a href="{{ route('contact') }}">Request details</a>
        </article>
        <article class="project-card">
            <span>Risk + Compliance</span>
            <h2>Risk Maturity Module</h2>
            <p>Captures risk inputs, maturity levels, compliance metrics, and dashboard-ready summaries.</p>
            <div class="tag-row"><b>Risk</b><b>Compliance</b><b>Dashboards</b></div>
            <a href="{{ route('contact') }}">Request details</a>
        </article>
    </div>
</section>

<section class="section muted">
    <div class="section-inner cta-panel">
        <div>
            <p class="eyebrow">Have a similar challenge?</p>
            <h2>Let’s map your workflow into a reliable application.</h2>
            <p>Send a short brief and I’ll respond with the best next step for your system or integration idea.</p>
        </div>
        <a class="button primary" href="{{ route('contact') }}">Request project help</a>
    </div>
</section>
@endsection
