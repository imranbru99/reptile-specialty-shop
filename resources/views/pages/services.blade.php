@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scalehaven offers husbandry consults, bioactive builds, feeder subscriptions, animal adoption matching, enclosure upgrades, and special-order sourcing across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['husbandry-consult','Husbandry Consult','https://images.unsplash.com/photo-1534567153574-2b121cfaebad?auto=format&fit=crop&w=1600&q=80'],
                ['bioactive-build','Bioactive Build','https://images.unsplash.com/photo-1504450874802-0ba2bcd9b5ae?auto=format&fit=crop&w=1600&q=80'],
                ['feeder-program','Feeder Program','https://images.unsplash.com/photo-1610621010730-d123017ee821?auto=format&fit=crop&w=1600&q=80'],
                ['adoption-match','Adoption Match','https://images.unsplash.com/photo-1555169062-012bdfc1b5f9?auto=format&fit=crop&w=1600&q=80'],
                ['enclosure-upgrade','Enclosure Upgrade','https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&w=1600&q=80'],
                ['special-order','Special Order Sourcing','https://images.unsplash.com/photo-1425082661705-1834bfd06f66?auto=format&fit=crop&w=1600&q=80'],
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
