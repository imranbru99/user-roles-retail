@extends('layouts.app')
@section('title', 'Velvetworks')
@section('meta_description', 'Velvetworks in Lisbon: For retail in Lisbon, Velvetworks uses User Roles Retail instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lisbon · Retail</p>
<h1>User Roles Retail</h1>
<p>Velvetworks in Lisbon: For retail in Lisbon, Velvetworks uses User Roles Retail instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Velvetworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Velvetworks keeps</h2>
<p class="lede">These six books are the operating record for User Roles Retail. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>User Roles Retail</h3><p>Counter, SKU, Aisle, Floor note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · User Roles Retail</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Velvetworks</h3><p>Money record, Issued, Net, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Person, Shift, Hired, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · User Roles Retail</h3><p>Supplier, Supplier SKU, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Velvetworks</h3><p>Entry, Owner, Location, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Velvetworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@user-roles-retail.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@user-roles-retail.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
