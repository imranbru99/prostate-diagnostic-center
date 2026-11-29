@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Peakridge runs multiparametric prostate MRI, PSA / free-PSA panels, MRI-ultrasound fusion biopsy, genomic risk panels, urodynamic screening visits, and multidisciplinary result reviews across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['multiparametric-prostate-mri','Multiparametric Prostate MRI','https://images.unsplash.com/photo-1559757175-5700dde675bc?auto=format&fit=crop&w=1600&q=80'],
                ['psa-free-psa-panel','PSA / Free-PSA Panel','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['mri-us-fusion-biopsy','MRI-US Fusion Biopsy','https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1600&q=80'],
                ['genomic-risk-panel','Genomic Risk Panel','https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80'],
                ['urodynamic-screening-visit','Urodynamic Screening Visit','https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=1600&q=80'],
                ['multidisciplinary-result-review','Multidisciplinary Result Review','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
