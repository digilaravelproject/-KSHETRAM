<?php
$page = [
    'key' => 'partners', 'title' => $builder->name.' – Builder Profile', 'post_id' => 9101,
    'body_class' => 'builder-profile-page wp-theme-astra ast-desktop',
    'styles' => require resource_path('views/frontend/styles/channel-partners.php'),
];
$projects = $builder->projects;
?>
@include('frontend.partials.head')
<link rel="stylesheet" href="{{ asset('assets/css/builder-projects.css?v=1') }}">
@include('frontend.partials.header')
<main class="bp-main">
 <section class="bp-metrics" data-cms-section="Builder statistics">
  <div><strong>{{ $projects->count() }}</strong><span>Active projects</span></div><div><strong>{{ $builder->years_experience }}</strong><span>Mumbai legacy</span></div><div><strong>{{ $builder->sqft_delivered }}</strong><span>Sq. ft. delivered</span></div><div><strong>{{ $builder->happy_families }}</strong><span>Happy families</span></div>
 </section>
 <section class="bp-section" data-cms-section="Builder projects">
  <p class="bp-kicker">Signature portfolio</p><h1>Projects by <em>{{ $builder->name }}</em></h1>@if($builder->intro)<p class="bp-intro">{{ $builder->intro }}</p>@endif
  <div class="bp-project-grid">@foreach($projects as $project)
   <article class="bp-project-card" style="background-image:url('{{ asset($project->hero_image) }}')"><div class="bp-card-top"><span>{{ $project->status }}</span><b>⌾ MahaRERA</b></div><div class="bp-card-content"><p>⌖ {{ $project->location }}</p><h2>{{ $project->name }}</h2><dl><div><dt>Config</dt><dd>{{ $project->configuration }}</dd></div><div><dt>Carpet area</dt><dd>{{ $project->carpet_area }}</dd></div><div><dt>Starting price</dt><dd>{{ $project->starting_price }}</dd></div></dl><a href="{{ route('projects.show', $project) }}">View project <span>→</span></a></div></article>
  @endforeach</div>
 </section>
 @php($benefits=$builder->benefits ?: [['title'=>'100% MahaRERA Compliant','description'=>'Every parcel, title deed, and construction milestone is independently reviewed and clearly documented.'],['title'=>'Global Architectural Pedigree','description'=>'Collaborations with acclaimed architects create purposeful homes with enduring design value.'],['title'=>'Low-Density Exclusivity','description'=>'Thoughtful planning, private arrival experiences and generous open spaces for everyday calm.']])
 <section class="bp-section bp-why" data-cms-section="Why choose builder"><p class="bp-kicker">Kshetram advisory assessment</p><h2>Why Choose <em>{{ $builder->name }}</em></h2><div class="bp-benefits">@foreach($benefits as $i=>$benefit)<article><span>{{ ['♢','◉','♙'][$i] ?? '◇' }}</span><h3>{{ $benefit['title'] }}</h3><p>{{ $benefit['description'] }}</p></article>@endforeach</div></section>
</main>
@include('frontend.partials.footer')
@include('frontend.partials.scripts')
