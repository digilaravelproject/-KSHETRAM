@extends('admin.layouts.app')
@section('title',$builder->exists?'Edit '.$builder->name:'Add Partner')
@push('styles')<style>
.heading{margin-bottom:30px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:22px}.full{grid-column:1/-1}.preview{display:flex;align-items:center;gap:20px;padding:18px;background:var(--cream)}.preview img{width:180px;height:90px;object-fit:contain;background:#fff}.benefits{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}.benefit{padding:18px;border:1px solid var(--line);display:grid;gap:14px}.check{display:flex;align-items:center;gap:10px}.check input{width:18px;height:18px}.actions{display:flex;justify-content:space-between;gap:12px;margin-top:25px}@media(max-width:850px){.form-grid,.benefits{grid-template-columns:1fr}.full{grid-column:auto}.actions{flex-direction:column}.actions .btn{width:100%}}
</style>@endpush
@section('content')
@php($editing=$builder->exists)
@php($benefits=$builder->benefits ?: [['title'=>'100% MahaRERA Compliant','description'=>'Every parcel, title deed, and construction milestone is independently reviewed and clearly documented.'],['title'=>'Global Architectural Pedigree','description'=>'Collaborations with acclaimed architects create purposeful homes with enduring design value.'],['title'=>'Low-Density Exclusivity','description'=>'Thoughtful planning, private arrival experiences and generous open spaces for everyday calm.']])
<div class="heading"><span class="eyebrow">Partner profile</span><h1 class="page-title">{{ $editing?'Edit '.$builder->name:'Add a new partner' }}</h1><p class="subtitle">{{ $editing?'Update the public partner profile using the fields below.':'Create a partner profile that can be linked to projects and displayed on the website.' }}</p></div>
<form method="POST" enctype="multipart/form-data" action="{{ $editing?route('admin.catalog.builders.update',$builder):route('admin.catalog.builders.store') }}">
@csrf @if($editing)@method('PUT')@endif
<section class="panel">
    <div class="panel-head"><h2>Profile content</h2><label class="check"><input type="checkbox" name="active" value="1" @checked(old('active',$builder->active ?? true))> Visible on website</label></div>
    <div class="panel-body"><div class="form-grid">
        <div class="field"><label>Partner name</label><input name="name" value="{{ old('name',$builder->name) }}" required>@error('name')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label>Current active projects</label><input value="{{ $editing ? $builder->projects_count : 0 }} (automatic)" disabled></div>
        <div class="field full"><label>Partner introduction</label><textarea name="intro" rows="3">{{ old('intro',$builder->intro) }}</textarea></div>
        <div class="field"><label>Years / legacy figure</label><input name="years_experience" value="{{ old('years_experience',$builder->years_experience) }}" required></div>
        <div class="field"><label>Sq. ft. delivered figure</label><input name="sqft_delivered" value="{{ old('sqft_delivered',$builder->sqft_delivered) }}" required></div>
        <div class="field"><label>Happy families figure</label><input name="happy_families" value="{{ old('happy_families',$builder->happy_families) }}" required></div>
        <div class="field full"><label>Partner logo {{ $editing?'(leave empty to keep current logo)':'' }}</label><div class="preview">@if($builder->logo_path)<img src="{{ asset($builder->logo_path) }}" alt="">@endif<input type="file" name="logo" accept="image/png,image/jpeg,image/webp" @required(!$editing)></div>@error('logo')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="full"><span class="eyebrow">Why choose this partner</span><div class="benefits">@foreach($benefits as $i=>$benefit)<div class="benefit"><div class="field"><label>Benefit {{ $i+1 }} title</label><input name="benefits[{{ $i }}][title]" value="{{ old("benefits.$i.title",$benefit['title']) }}" required></div><div class="field"><label>Description</label><textarea name="benefits[{{ $i }}][description]" rows="5" required>{{ old("benefits.$i.description",$benefit['description']) }}</textarea></div></div>@endforeach</div></div>
    </div></div>
</section>
<div class="actions"><a class="btn btn-outline" href="{{ route('admin.catalog.index') }}">← Back</a><button class="btn" type="submit">{{ $editing?'Save partner profile':'Create partner' }}</button></div>
</form>
@endsection
