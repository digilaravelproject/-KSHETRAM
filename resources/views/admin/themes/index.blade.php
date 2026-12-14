@extends('admin.layouts.app')
@section('title', 'Theme')

@push('styles')
<style>
.theme-heading{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:28px}.theme-count{display:inline-grid;place-items:center;min-width:29px;height:29px;margin-left:8px;border-radius:50%;background:#eee7dc;color:#77694f;font:600 12px "Albert Sans"}.theme-grid{display:grid;grid-template-columns:minmax(310px,520px);gap:24px}.theme-card{overflow:hidden;background:#fff;border:1px solid var(--line);box-shadow:0 18px 55px rgba(46,29,3,.08)}.theme-preview{position:relative;height:310px;overflow:hidden;background:#ede9e1;border-bottom:1px solid var(--line)}.theme-preview iframe{width:1440px;height:900px;border:0;transform:scale(.36);transform-origin:top left;pointer-events:none}.active-badge{position:absolute;z-index:2;top:18px;left:18px;padding:7px 12px;border-radius:99px;background:#39754b;color:#fff;font-size:11px;font-weight:700;letter-spacing:.5px}.theme-info{padding:26px}.theme-info h2{margin:0 0 5px;font:400 35px "Instrument Serif"}.theme-meta{color:var(--muted);font-size:12px}.theme-info p{max-width:450px;margin:18px 0;color:var(--muted);line-height:1.65}.theme-status{display:flex;align-items:center;gap:8px;margin:0 0 22px;color:#39754b;font-size:12px;font-weight:600}.theme-status:before{content:"";width:8px;height:8px;border-radius:50%;background:#39754b}.theme-actions{display:flex;gap:10px;flex-wrap:wrap}.page-shortcuts{margin-top:34px}.page-shortcuts h2{font:400 30px "Instrument Serif"}.shortcut-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:10px}.shortcut{display:flex;justify-content:space-between;align-items:center;padding:15px 16px;border:1px solid var(--line);background:#fff;text-decoration:none;font-size:13px}.shortcut:hover{border-color:var(--gold);background:#fffaf0}.shortcut span{color:var(--gold-bright);font-size:18px}@media(max-width:600px){.theme-heading{display:block}.theme-preview{height:220px}.theme-preview iframe{transform:scale(.26)}.theme-info{padding:20px}.theme-actions .btn{width:100%}}
</style>
@endpush

@section('content')
<div class="theme-heading"><div><span class="eyebrow">Appearance</span><h1 class="page-title">Theme</h1><p class="subtitle">Manage the active Kshetram website design and customize its content without using code.</p></div><a class="btn btn-outline" href="{{ route('home') }}" target="_blank">View website ↗</a></div>

<h2 style="font:400 31px 'Instrument Serif';margin:0 0 17px">My themes <span class="theme-count">1</span></h2>
<div class="theme-grid">
    <article class="theme-card">
        <div class="theme-preview"><span class="active-badge">Active</span><iframe src="{{ route('admin.pages.document',$homepage) }}" title="Kshetram theme preview" tabindex="-1"></iframe></div>
        <div class="theme-info"><h2>Kshetram Realty</h2><div class="theme-meta">Signature theme · Version 1.0</div><p>The active responsive design for Kshetram Realty. Customize page sections, wording, links, and photographs through guided fields.</p><div class="theme-status">Active on the website</div><div class="theme-actions"><a class="btn" href="{{ route('admin.themes.customize',$homepage) }}">Customize</a><a class="btn btn-outline" href="{{ route('home') }}" target="_blank">Open website</a></div></div>
    </article>
</div>

<section class="page-shortcuts"><h2>Quick page access</h2><div class="shortcut-grid">@foreach($pages as $managedPage)<a class="shortcut" href="{{ route('admin.themes.customize',$managedPage) }}">{{ $managedPage->title }} <span>→</span></a>@endforeach</div></section>
@endsection
