@extends('layouts.app')

@section('title', 'Sparkweld Works')
@section('meta_description', 'Pittsburgh metal fab where cut lists, weld procedures, and travelers share one ops stack — not grease-pencil notes on the shear.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Sparkweld<br>Works</h1>
        <p>Pittsburgh metal fab where cut lists, weld procedures, and travelers share one ops stack — not grease-pencil notes on the shear.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a fab quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See fabrication services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sparkweld offers laser/plasma cutting, MIG/TIG welding, brake forming, structural assemblies, powder-coat coordination, and rush repair fab across Western PA.</p>
        <div class="grid-3">
            @foreach([
                ['laser-plasma-cut','Laser / Plasma Cut','Nest files on the traveler.','https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80'],
                ['mig-tig-weld','MIG / TIG Weld','WPS notes with QC checkpoints.','https://images.unsplash.com/photo-1581094794329-c8112c4e5190?auto=format&fit=crop&w=1600&q=80'],
                ['structural-assembly','Structural Assemblies','Hardware lists before crate.','https://images.unsplash.com/photo-1565043589221-1a6fd9ae45c7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Western PA plants call Sparkweld</h2>
        <p class="lede">A Strip District shop that treats nest files, WPS notes, and dock appointments as documented work — not tribal knowledge.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Traveler clarity</h3>
                <p>Every job carries cut, weld, and QC steps on one ticket.</p>
            </div>
            <div class="panel">
                <h3>Material lots logged</h3>
                <p>Plate and tube heat lots stay tied to the PO.</p>
            </div>
            <div class="panel">
                <h3>ERP-run floor</h3>
                <p>Inventory, invoices, and ship dates sit next to the fab board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Sparkweld ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>41</strong> Open jobs</div>
                    <div class="metric"><strong>$278k</strong> Pipeline</div>
                    <div class="metric"><strong>7</strong> On weld</div>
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
