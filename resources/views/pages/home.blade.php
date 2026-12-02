@extends('layouts.app')
@section('title', 'Copperdesk')
@section('meta_description', 'Copperdesk keeps Purchase Order Food on one screen so a restaurant team in Berlin can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Berlin · Restaurant</p>
<h1>Purchase Order Food</h1>
<p>Copperdesk keeps Purchase Order Food on one screen so a restaurant team in Berlin can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Copperdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Copperdesk keeps</h2>
<p class="lede">These six books are the operating record for Purchase Order Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Purchase Order Food</h3><p>Purchase order number, Vendor, Needed by, PO state</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Purchase Order Food</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Copperdesk</h3><p>Money record, Due, Paid, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Berlin</h3><p>Person, Hourly rate, Skill, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Purchase Order Food</h3><p>Supplier, Last cost, Lead days, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Copperdesk</h3><p>Entry, Location, What happened, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Copperdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@purchase-order-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@purchase-order-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
