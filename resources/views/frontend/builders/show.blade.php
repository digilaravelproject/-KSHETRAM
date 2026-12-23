<?php
$page = [
    'key' => 'partners', 'title' => $builder->name.' – Builder Profile', 'post_id' => 9101,
    'body_class' => 'builder-profile-page wp-theme-astra ast-desktop',
    'styles' => require resource_path('views/frontend/styles/channel-partners.php'),
];
$projects = $builder->projects;
?>
@include('frontend.partials.head')
<link rel="stylesheet" href="{{ asset('assets/css/builder-projects.css?v=2') }}">
<link rel="stylesheet" href="{{ asset('assets/css/builder-project-overrides.css?v=1') }}">
@include('frontend.partials.header')
<main class="bp-main">
 <nav class="bp-crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('frontend.partners') }}">Channel Partners</a><span>/</span><strong>{{ $builder->name }}</strong></nav>
 <section class="bp-section" data-cms-section="Builder projects">
  <p class="bp-kicker">Signature portfolio</p><h1>Projects by <em>{{ $builder->name }}</em></h1>@if($builder->intro)<p class="bp-intro">{{ $builder->intro }}</p>@endif
  <div class="bp-project-grid">@foreach($projects as $project)
   <article class="bp-project-card" style="background-image:url('{{ asset($project->hero_image) }}')"><div class="bp-card-top"><span>{{ $project->status }}</span><b>⌾ MahaRERA</b></div><div class="bp-card-content"><p>⌖ {{ $project->location }}</p><h2>{{ $project->name }}</h2><dl><div><dt>Config</dt><dd>{{ $project->configuration }}</dd></div><div><dt>Carpet area</dt><dd>{{ $project->carpet_area }}</dd></div><div><dt>Starting price</dt><dd>{{ $project->starting_price }}</dd></div></dl><a href="{{ route('projects.show', $project) }}">View project <span>→</span></a></div></article>
  @endforeach</div>
 </section>
</main>
@include('frontend.partials.footer')
@include('frontend.partials.scripts')
