@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sparkweld offers laser/plasma cutting, MIG/TIG welding, brake forming, structural assemblies, powder-coat coordination, and rush repair fab across Western PA.</p>
        <div class="grid-3">
            @foreach([
                ['laser-plasma-cut','Laser / Plasma Cutting','https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80'],
                ['mig-tig-weld','MIG / TIG Welding','https://images.unsplash.com/photo-1581094794329-c8112c4e5190?auto=format&fit=crop&w=1600&q=80'],
                ['brake-forming','Brake Forming','https://images.unsplash.com/photo-1565043589221-1a6fd9ae45c7?auto=format&fit=crop&w=1600&q=80'],
                ['structural-assembly','Structural Assemblies','https://images.unsplash.com/photo-1537462715879-360eeb61a0ad?auto=format&fit=crop&w=1600&q=80'],
                ['powder-coat-coord','Powder Coat Coordination','https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1600&q=80'],
                ['rush-repair','Rush Repair Fab','https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1600&q=80'],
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
