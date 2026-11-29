@extends('layouts.app')

@section('title', 'Peakridge Prostate Diagnostics')
@section('meta_description', 'Denver prostate diagnostics with MRI fusion boards, PSA panels, and biopsy pathways — so every workup file is ready before urology consults.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Peakridge<br>Prostate Diagnostics</h1>
        <p>Denver prostate diagnostics with MRI fusion boards, PSA panels, and biopsy pathways — so every workup file is ready before urology consults.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a diagnostic visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse prostate services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Peakridge runs multiparametric prostate MRI, PSA / free-PSA panels, MRI-ultrasound fusion biopsy, genomic risk panels, urodynamic screening visits, and multidisciplinary result reviews across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['multiparametric-prostate-mri','Multiparametric Prostate MRI','PI-RADS scoring with prep boards.','https://images.unsplash.com/photo-1559757175-5700dde675bc?auto=format&fit=crop&w=1600&q=80'],
                ['mri-us-fusion-biopsy','MRI-US Fusion Biopsy','Target maps with pathology ETAs.','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['psa-free-psa-panel','PSA / Free-PSA Panel','Serial trends beside the pathway.','https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Front Range urologists refer Peakridge</h2>
        <p class="lede">A prostate diagnostic center that treats MRI scoring, PSA trends, and fusion biopsy logistics as one board — not disconnected lab portals.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>MRI fusion boards that stick</h3>
                <p>PI-RADS notes and targets live on the workup job.</p>
            </div>
            <div class="panel">
                <h3>PSA panels with trend views</h3>
                <p>Serial labs publish beside the pathway file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run prostate ops</h3>
                <p>Referrals, kits, invoices, and reviews stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Peakridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Workups this week</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Pending fusion biopsies</div>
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
