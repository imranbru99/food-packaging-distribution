@extends('layouts.app')

@section('title', 'Cratewell Foods')
@section('meta_description', 'Indianapolis packaging lines and refrigerated routes with lot IDs on every ticket — so retailers and food brands get intact cases and arrival windows they can plan around.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cratewell<br>Foods</h1>
        <p>Indianapolis packaging lines and refrigerated routes with lot IDs on every ticket — so retailers and food brands get intact cases and arrival windows they can plan around.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a distribution quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See packaging services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cratewell handles primary packaging, secondary case packing, cold-chain distribution, cross-dock, retail-ready kits, and wholesale fulfillment for Central Indiana food brands and retailers.</p>
        <div class="grid-3">
            @foreach([
                ['primary-packaging','Primary Packaging','Fill, seal, and lot-label for shelf life.','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
                ['cold-chain-distribution','Cold-Chain Distribution','Temp-logged routes with honest windows.','https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-fulfillment','Wholesale Fulfillment','Multi-SKU picks that match the invoice.','https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Central Indiana ships with Cratewell</h2>
        <p class="lede">Ops teams who treat seal integrity, temp logs, and route density as product — tracked in one distribution ERP.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lot-level truth</h3>
                <p>Case IDs and temp checks stay on the job ticket.</p>
            </div>
            <div class="panel">
                <h3>Route windows that hold</h3>
                <p>Dispatch paces stops for real dock times — not fantasy ETA.</p>
            </div>
            <div class="panel">
                <h3>ERP-run warehouse</h3>
                <p>Inventory, invoices, and appointments live in Filament for buyers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cratewell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>52</strong> Open loads</div>
                    <div class="metric"><strong>$410k</strong> Month book</div>
                    <div class="metric"><strong>860</strong> SKU lines</div>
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
