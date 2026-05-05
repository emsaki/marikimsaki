@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section class="hero section">
    <div class="section-inner hero-grid">
        <div class="hero-copy">
            <p class="eyebrow">Laravel, PostgreSQL, APIs, Nginx</p>
            <h1>Mariki Msaki</h1>
            <h2>Full Stack Developer building scalable data systems.</h2>
            <p>I design dependable Laravel platforms for payroll, compliance, service tracking, reporting, and public-sector integrations.</p>
            <div class="button-row">
                <a class="button primary" href="{{ route('projects') }}">View Projects</a>
                <a class="button secondary" href="{{ route('contact') }}">Contact Me</a>
            </div>
            <div class="trust-row" aria-label="Key strengths">
                <span>Queue-driven workflows</span>
                <span>Data-heavy dashboards</span>
                <span>Secure integrations</span>
            </div>
        </div>
        <div class="hero-visual" aria-label="Portfolio system preview">
            <div class="visual-header">
                <div>
                    <strong>Operations Console</strong>
                    <span>Live portfolio preview</span>
                </div>
                <b>99.9%</b>
            </div>
            <div class="metric-strip">
                <span><b>10k+</b> records</span>
                <span><b>SLA</b> queues</span>
                <span><b>API</b> jobs</span>
            </div>
            <div class="chart-lines">
                <i></i><i></i><i></i><i></i>
            </div>
            <div class="visual-table">
                <span>Payroll sync</span><strong>Healthy</strong>
                <span>Escalation job</span><strong>Running</strong>
                <span>Risk report</span><strong>Ready</strong>
            </div>
        </div>
    </div>
</section>

<section class="section muted">
    <div class="section-inner split">
        <div>
            <p class="eyebrow">About</p>
            <h2>Focused on practical systems that teams can trust.</h2>
        </div>
        <p>My work blends full-stack development, data workflows, and integrations. I specialize in Laravel applications, PostgreSQL-backed reporting, queue-driven jobs, and clean interfaces for operational teams.</p>
    </div>
</section>

<section class="section">
    <div class="section-inner">
        <div class="section-heading">
            <p class="eyebrow">Core Skills</p>
            <h2>Built around your current stack.</h2>
        </div>
        <div class="skill-grid">
            <article><span>01</span><h3>Backend</h3><p>Laravel, PHP, queues, scheduled jobs</p></article>
            <article><span>02</span><h3>Frontend</h3><p>Blade, JavaScript, jQuery, DataTables</p></article>
            <article><span>03</span><h3>Database</h3><p>PostgreSQL, MySQL, reporting logic</p></article>
            <article><span>04</span><h3>DevOps</h3><p>Nginx, Linux, XAMPP, deployment</p></article>
            <article><span>05</span><h3>Integrations</h3><p>ESB APIs, NIDA flows, external services</p></article>
            <article><span>06</span><h3>Data Systems</h3><p>Payroll, compliance, SLA tracking</p></article>
        </div>
    </div>
</section>

<section class="section muted">
    <div class="section-inner">
        <div class="section-heading">
            <p class="eyebrow">Featured Projects</p>
            <h2>Real work, clearly explained.</h2>
        </div>
        <div class="card-grid">
            <article class="project-card">
                <span>Payroll</span>
                <h3>Payroll System</h3>
                <p>Employee contribution, arrears tracking, and large upload processing for payroll operations.</p>
                <a href="{{ route('projects') }}">Explore project</a>
            </article>
            <article class="project-card">
                <span>SLA</span>
                <h3>HDMS / SLA Management</h3>
                <p>Automated service tracking, escalation logic, and queue-backed notifications.</p>
                <a href="{{ route('projects') }}">Explore project</a>
            </article>
            <article class="project-card">
                <span>Risk</span>
                <h3>Risk Maturity Module</h3>
                <p>Compliance metrics, maturity scoring, and reporting for decision makers.</p>
                <a href="{{ route('projects') }}">Explore project</a>
            </article>
        </div>
    </div>
</section>

<section class="section cta-band">
    <div class="section-inner cta-panel">
        <div>
            <p class="eyebrow">Available for collaboration</p>
            <h2>Need a dependable system for data-heavy workflows?</h2>
            <p>Share the workflow, current bottlenecks, and expected users. I can help turn it into a clear Laravel-based solution.</p>
        </div>
        <a class="button primary" href="{{ route('contact') }}">Start a conversation</a>
    </div>
</section>
@endsection
