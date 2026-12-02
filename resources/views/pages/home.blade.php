@extends('layouts.app')
@section('title', 'Primeworks')
@section('meta_description', 'Primeworks keeps Retail KPI Tracker on one screen so a retail team in Stockholm can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Stockholm · Retail</p>
<h1>Retail KPI Tracker</h1>
<p>Primeworks keeps Retail KPI Tracker on one screen so a retail team in Stockholm can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Primeworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Primeworks keeps</h2>
<p class="lede">These six books are the operating record for Retail KPI Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail KPI Tracker</h3><p>Counter, SKU, Aisle, Floor note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail KPI Tracker</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primeworks</h3><p>Money record, Issued, Net, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Stockholm</h3><p>Person, Shift, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail KPI Tracker</h3><p>Supplier, Supplier SKU, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primeworks</h3><p>Entry, Owner, Location, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Primeworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-kpi-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-kpi-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
