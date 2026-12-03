@extends('layouts.app')
@section('title', 'Anchorroom')
@section('meta_description', 'Education Control Panel is the operating desk Anchorroom uses in Sao Paulo for education work: customers, stock, money, and the people on the campus.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Education</p>
<h1>Education Control Panel</h1>
<p>Education Control Panel is the operating desk Anchorroom uses in Sao Paulo for education work: customers, stock, money, and the people on the campus.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Anchorroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Anchorroom keeps</h2>
<p class="lede">These six books are the operating record for Education Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Education Control Panel</h3><p>Learner code, Course, Session date, Class note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Education Control Panel</h3><p>Learner, Guardian, Attendance, Active</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Anchorroom</h3><p>Reference, Approved, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Station, Review, Crew note, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Education Control Panel</h3><p>Supplier contact, Quality ok, Supply note, Tax number</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Anchorroom</h3><p>Owner, Severity, Witness, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Anchorroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@education-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@education-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
