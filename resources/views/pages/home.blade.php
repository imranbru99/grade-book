@extends('layouts.app')
@section('title', 'Umberandco')
@section('meta_description', 'Umberandco keeps Grade Book on one screen so a education team in Dubai can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dubai · Education</p>
<h1>Grade Book</h1>
<p>Umberandco keeps Grade Book on one screen so a education team in Dubai can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Umberandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Umberandco keeps</h2>
<p class="lede">These six books are the operating record for Grade Book. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Grade Book</h3><p>Learner code, Course, Fee balance, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Grade Book</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Umberandco</h3><p>Reference, Receipt sent, Late fee, Approved</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dubai</h3><p>Skill, Review, Overtime ok, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Grade Book</h3><p>Currency, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Umberandco</h3><p>Owner, Location, What happened, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Umberandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@grade-book.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@grade-book.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
