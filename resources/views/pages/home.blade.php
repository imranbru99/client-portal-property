@extends('layouts.app')
@section('title', 'Cleartable')
@section('meta_description', 'Cleartable in Medellin: For real estate in Medellin, Cleartable uses Client Portal Property instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Medellin · Real estate</p>
<h1>Client Portal Property</h1>
<p>Cleartable in Medellin: For real estate in Medellin, Cleartable uses Client Portal Property instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cleartable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cleartable keeps</h2>
<p class="lede">These six books are the operating record for Client Portal Property. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Client Portal Property</h3><p>Property code, Address, Available, Property state</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Client Portal Property</h3><p>Account, Contact, Customer since, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cleartable</h3><p>Currency, Approved, Money note, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Emergency contact, Hired, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Client Portal Property</h3><p>Currency, Lead days, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cleartable</h3><p>Witness, Minutes, Visible to the team, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cleartable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@client-portal-property.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@client-portal-property.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
