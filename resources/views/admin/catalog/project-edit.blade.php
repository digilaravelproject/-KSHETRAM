@extends('admin.layouts.app')
@section('title',$project->exists?'Edit '.$project->name:'Add Project')
@push('styles')<style>
.heading{margin-bottom:30px}.form-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:22px}.full{grid-column:1/-1}.check{display:flex;align-items:center;gap:10px}.check input{width:18px;height:18px}.preview{padding:18px;background:var(--cream)}.preview img{display:block;width:100%;max-height:320px;object-fit:cover;margin-bottom:15px}.gallery{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}.gallery label{position:relative;display:block;border:1px solid var(--line);padding:8px}.gallery img{width:100%;height:120px;object-fit:cover}.gallery span{display:flex;gap:7px;align-items:center;margin-top:7px;font-size:11px}.actions{display:flex;justify-content:space-between;gap:12px;margin-top:25px}@media(max-width:850px){.form-grid{grid-template-columns:1fr}.full{grid-column:auto}.gallery{grid-template-columns:1fr 1fr}.actions{flex-direction:column}.actions .btn{width:100%}}
</style>@endpush
@section('content')
@php($editing=$project->exists)
<div class="heading"><span class="eyebrow">Property catalog</span><h1 class="page-title">{{ $editing?'Edit '.$project->name:'Add a new project' }}</h1><p class="subtitle">Update the public project page using clear fields. Photos appear immediately after saving.</p></div>
<form method="POST" enctype="multipart/form-data" action="{{ $editing?route('admin.catalog.projects.update',$project):route('admin.catalog.projects.store') }}">@csrf @if($editing)@method('PUT')@endif
<section class="panel"><div class="panel-head"><h2>Project details</h2><label class="check"><input type="checkbox" name="active" value="1" @checked(old('active',$project->active ?? true))> Visible on website</label></div><div class="panel-body"><div class="form-grid">
<div class="field"><label>Partner</label><select name="builder_id" required>@foreach($builders as $builder)<option value="{{ $builder->id }}" @selected(old('builder_id',$project->builder_id)==$builder->id)>{{ $builder->name }}</option>@endforeach</select></div>
<div class="field"><label>Project name</label><input name="name" value="{{ old('name',$project->name) }}" required></div>
<div class="field"><label>Status</label><select name="status" required>@foreach(['New Launch','Under Construction','Ready to Move'] as $status)<option @selected(old('status',$project->status)===$status)>{{ $status }}</option>@endforeach</select></div>
<div class="field"><label>Display order</label><input type="number" name="sort_order" min="0" value="{{ old('sort_order',$project->sort_order ?? 1) }}" required></div>
<div class="field full"><label>Location</label><input name="location" value="{{ old('location',$project->location) }}" required></div>
<div class="field"><label>Starting price</label><input name="starting_price" value="{{ old('starting_price',$project->starting_price) }}" required placeholder="₹ 9.2 Cr Onwards"></div>
<div class="field"><label>MahaRERA number</label><input name="rera_number" value="{{ old('rera_number',$project->rera_number) }}"></div>
<div class="field"><label>Configuration</label><input name="configuration" value="{{ old('configuration',$project->configuration) }}" required placeholder="3 & 4 BHK Deck Homes"></div>
<div class="field"><label>Carpet area</label><input name="carpet_area" value="{{ old('carpet_area',$project->carpet_area) }}" required></div>
<div class="field"><label>Possession</label><input name="possession" value="{{ old('possession',$project->possession) }}"></div>
<div class="field"><label>Elevation</label><input name="elevation" value="{{ old('elevation',$project->elevation) }}"></div>
<div class="field"><label>Total units</label><input name="total_units" value="{{ old('total_units',$project->total_units) }}"></div>
<div class="field full"><label>Short summary</label><textarea name="summary" rows="3" required>{{ old('summary',$project->summary) }}</textarea></div>
<div class="field full"><label>Project overview</label><textarea name="overview" rows="5" required>{{ old('overview',$project->overview ?: $project->summary) }}</textarea></div>
<div class="field full"><label>Key highlights — one item per line</label><textarea name="highlights_text" rows="6" required>{{ old('highlights_text',implode("\n",$project->highlights ?: ['Deep landscaped decks and considered outdoor living','Efficient planning with excellent natural light','Premium resident amenities and arrival experience','Clear MahaRERA documentation and advisory support'])) }}</textarea></div>
<div class="field full"><label>Main cover photo {{ $editing?'':'*' }}</label><div class="preview">@if($project->hero_image)<img src="{{ asset($project->hero_image) }}" alt="">@endif<input type="file" name="hero" accept="image/png,image/jpeg,image/webp" @required(!$editing)></div>@error('hero')<span class="error">{{ $message }}</span>@enderror</div>
@if($editing && count($project->gallery_images ?? []))<div class="field full"><label>Current gallery — check photos to remove</label><div class="gallery">@foreach($project->gallery_images as $image)<label><img src="{{ asset($image) }}" alt=""><span><input type="checkbox" name="remove_gallery[]" value="{{ $image }}"> Remove</span></label>@endforeach</div></div>@endif
<div class="field full"><label>{{ $editing?'Add more gallery photos':'Gallery photos' }}</label><input type="file" name="gallery[]" accept="image/png,image/jpeg,image/webp" multiple><small>Choose up to 12 JPG, PNG, or WebP photos.</small></div>
</div></div></section>
@if($errors->any())<div class="flash" style="border-color:#9d342d;background:#fff1ef;color:#9d342d;margin-top:20px">Please correct the highlighted information: {{ $errors->first() }}</div>@endif
<div class="actions"><a class="btn btn-outline" href="{{ route('admin.catalog.index') }}">← Back</a><button class="btn" type="submit">{{ $editing?'Save project':'Create project' }}</button></div></form>
@endsection
