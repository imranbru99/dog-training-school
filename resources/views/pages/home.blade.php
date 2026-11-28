@extends('layouts.app')

@section('title', 'Heelcraft Training Co')
@section('meta_description', 'Obedience, puppy manners, and sport foundations for Austin dogs — evaluations, class blocks, and private lessons tracked from first heel to graduation certificate.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Heelcraft<br>Training Co</h1>
        <p>Obedience, puppy manners, and sport foundations for Austin dogs — evaluations, class blocks, and private lessons tracked from first heel to graduation certificate.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a training eval</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View training programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Heelcraft runs puppy manners, basic obedience, reactivity coaching, sport foundations, private lessons, and board-and-train evaluations across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['puppy-manners','Puppy Manners','Early socialization and household foundations.','https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1600&q=80'],
                ['basic-obedience','Basic Obedience','Heel, recall, and leash manners that stick.','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
                ['reactivity-coaching','Reactivity Coaching','Threshold-aware plans for leash frustration.','https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Austin handlers choose Heelcraft</h2>
        <p class="lede">Trainers who treat homework, leash skills, and progress notes as one system — not a weekend tip sheet that evaporates by Monday.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Eval-first plans</h3>
                <p>We match class tracks to age, drive, and household goals before selling a package.</p>
            </div>
            <div class="panel">
                <h3>Homework that sticks</h3>
                <p>Session notes and drills live on the student record so progress is measurable.</p>
            </div>
            <div class="panel">
                <h3>ERP-run school</h3>
                <p>Enrollments, gear kits, and invoices stay visible for trainers and clients.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Heelcraft ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>48</strong> Active students</div>
                    <div class="metric"><strong>$92k</strong> Pipeline</div>
                    <div class="metric"><strong>26</strong> Class seats</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
