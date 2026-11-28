@extends('layouts.app')

@section('title', 'Scalehaven Reptiles')
@section('meta_description', 'Healthy reptiles, bioactive setups, and feeder programs for Central Texas — husbandry-first retail with ERP-tracked stock from quarantine to take-home.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Scalehaven<br>Reptiles</h1>
        <p>Healthy reptiles, bioactive setups, and feeder programs for Central Texas — husbandry-first retail with ERP-tracked stock from quarantine to take-home.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a husbandry consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse shop services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Scalehaven offers husbandry consults, bioactive builds, feeder subscriptions, animal adoption matching, enclosure upgrades, and special-order sourcing across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['husbandry-consult','Husbandry Consult','Species-fit review before you buy or upgrade.','https://images.unsplash.com/photo-1534567153574-2b121cfaebad?auto=format&fit=crop&w=1600&q=80'],
                ['bioactive-build','Bioactive Build','Drainage, plants, and clean-up crews that hold.','https://images.unsplash.com/photo-1504450874802-0ba2bcd9b5ae?auto=format&fit=crop&w=1600&q=80'],
                ['feeder-program','Feeder Program','Scheduled feeders with freshness logs.','https://images.unsplash.com/photo-1610621010730-d123017ee821?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why keepers choose Scalehaven</h2>
        <p class="lede">Austin reptile staff who treat enclosure design, quarantine notes, and feeder quality as one system — not impulse sales.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Quarantine-first intake</h3>
                <p>New arrivals get logged health notes before they hit the sales floor.</p>
            </div>
            <div class="panel">
                <h3>Bioactive that works</h3>
                <p>Substrate, drainage, and clean-up crews scoped for Texas heat and humidity swings.</p>
            </div>
            <div class="panel">
                <h3>ERP-run inventory</h3>
                <p>Animals, feeders, and hard goods stay visible for staff and special-order clients.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Scalehaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Animals in care</div>
                    <div class="metric"><strong>$88k</strong> Pipeline</div>
                    <div class="metric"><strong>42</strong> Feeder lots</div>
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
