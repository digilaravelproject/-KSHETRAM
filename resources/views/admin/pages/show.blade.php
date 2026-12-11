@extends('admin.layouts.app')
@section('title', $page->title)
@push('styles')
<style>.page-heading{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:28px}.page-preview{background:#fff;overflow:hidden}.preview-frame{width:100%;min-height:700px;border:0;background:#fff;display:block;overflow:hidden}.status-pill{display:inline-flex;padding:7px 11px;background:{{ $page->content_html ? '#edf7ef' : '#f5efe4' }};color:{{ $page->content_html ? '#315e3b' : '#77694f' }};font-size:10px;text-transform:uppercase;letter-spacing:1.3px}@media(max-width:700px){.page-heading{display:block}.page-heading .btn{margin-top:20px;width:100%}.preview-frame{min-height:520px}.page-preview{margin-inline:-1px}.status-pill{line-height:1.4}}</style>
@endpush
@section('content')
<div class="page-heading"><div><span class="eyebrow">{{ $page->kind === 'static' ? 'Static page' : 'Website page' }}</span><h1 class="page-title">{{ $page->title }}</h1><p class="subtitle">Review the complete page below, then open the visual editor to change text, images, or content divisions.</p></div><a class="btn" href="{{ route('admin.pages.edit',$page) }}">Edit page</a></div>
<section class="panel"><div class="panel-head"><h2>Live page</h2><span class="status-pill">{{ $page->content_html ? 'Custom version published' : 'Original design' }}</span></div><div class="page-preview"><iframe class="preview-frame" id="pagePreviewFrame" scrolling="no" src="{{ route('admin.pages.document',$page) }}" title="{{ $page->title }} preview"></iframe></div></section>
@endsection
@push('scripts')
<script>(()=>{const frame=document.getElementById('pagePreviewFrame');function fit(){try{const d=frame.contentDocument;if(!d)return;d.documentElement.style.overflow='hidden';d.body.style.overflow='hidden';frame.style.height=Math.max(d.documentElement.scrollHeight,d.body.scrollHeight,700)+'px'}catch(e){}}frame.addEventListener('load',()=>{fit();const d=frame.contentDocument;if(window.ResizeObserver&&d?.body)new ResizeObserver(fit).observe(d.body);setTimeout(fit,500);setTimeout(fit,1500)});window.addEventListener('resize',fit)})();</script>
@endpush
