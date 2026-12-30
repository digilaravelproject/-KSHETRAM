<section class="pg-pillars-section" aria-label="Process and Guidance" @if(empty($tabs)) hidden @endif>
    <div class="pg-pillars-inner">
        @foreach($tabs as $tab)
            <div class="hww-pill">
                <a class="elementor-button" href="#{{ $tab['id'] }}">
                    <span class="elementor-button-text"><b>{{ sprintf('%02d', $loop->iteration) }}</b>{{ $tab['title'] }}</span>
                </a>
            </div>
        @endforeach
    </div>
</section>
