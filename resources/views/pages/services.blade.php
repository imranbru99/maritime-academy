@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tideforge offers Maritime Academy Admissions, Deck & Engine Degree Tracks, Ship Simulator Labs, Coast Guard Credential Desk, Campus Housing & Registrar, and Continuing Maritime Education pathways across Norfolk, Virginia Beach, Chesapeake, Portsmouth & Hampton Roads.</p>
        <div class="grid-3">
            @foreach([
                ['maritime-academy-admissions','Maritime Academy Admissions','https://images.unsplash.com/photo-1544551763-5a46f3f2d4d6?auto=format&fit=crop&w=1600&q=80'],
                ['deck-engine-degree-tracks','Deck & Engine Degree Tracks','https://images.unsplash.com/photo-1558981403-c5f91a2c0788?auto=format&fit=crop&w=1600&q=80'],
                ['ship-simulator-labs','Ship Simulator Labs','https://images.unsplash.com/photo-1569263979107-4b3f31173572?auto=format&fit=crop&w=1600&q=80'],
                ['coast-guard-credential-desk','Coast Guard Credential Desk','https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&w=1600&q=80'],
                ['campus-housing-registrar','Campus Housing & Registrar','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-maritime-education','Continuing Maritime Education','https://images.unsplash.com/photo-1493246333633-7042fe66d3fe?auto=format&fit=crop&w=1600&q=80'],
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
