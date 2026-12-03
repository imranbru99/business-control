@extends('layouts.app')
@section('title', 'Yarrowpoint')
@section('meta_description', 'Nairobi is where Yarrowpoint put Business Control. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Local business</p>
<h1>Business Control</h1>
<p>Nairobi is where Yarrowpoint put Business Control. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Yarrowpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Yarrowpoint keeps</h2>
<p class="lede">These six books are the operating record for Business Control. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Control</h3><p>Job title, Booked for, Due, Finished</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Control</h3><p>Account, Phone, City, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowpoint</h3><p>Money record, Payer, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Person, Role title, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Control</h3><p>Supplier, Item, Last cost, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowpoint</h3><p>Entry, Happened, Follow up, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Yarrowpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-control.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-control.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
