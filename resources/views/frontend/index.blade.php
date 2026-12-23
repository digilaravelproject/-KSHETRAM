<?php

/* ------------------------------------------------------------------ helpers */
if (!function_exists('kr_e')) {
function kr_e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function kr_live(array $rows) {
    $rows = array_filter($rows, function ($r) {
        return !empty($r['enabled']) && (!array_key_exists('published', $r) || !empty($r['published']));
    });
    usort($rows, function ($a, $b) { return ($a['sort'] ?? 0) <=> ($b['sort'] ?? 0); });
    return array_values($rows);
}
function kr_asset($path) { return url($path); }
function kr_has($path) { return $path && file_exists(public_path('/' . $path)); }
function kr_wa($num, $text) { return 'https://wa.me/' . $num . '?text=' . rawurlencode($text); }
function kr_ph($cls = '') {
    return '<div class="kr-ph ' . $cls . '" aria-hidden="true"><svg viewBox="0 0 120 80" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M8 72h104M16 72V34h22v38M38 72V18h26v54M64 72V40h18v32M82 72V28h22v44"/><path d="M45 28h12M45 38h12M45 48h12M45 58h12" opacity=".6"/></svg></div>';
}
}

/* ------------------------------------------------------------------ settings */
$kr_contact = [
    'office'  => ['KSHETRAM REALTY LLP', 'Office No. __, Building Name, Street / Road', 'Locality, Mumbai, Maharashtra 4000XX'],
    'phones'  => ['+91 00000 00000' => 'tel:+910000000000', '+91 00000 00001' => 'tel:+910000000001'],
    'wa'      => '910000000000',
    'email'   => 'hello@kshetram.in',
    'hours'   => ['Monday to Saturday: 10:00 AM – 7:00 PM', 'Sunday: By appointment only'],
    'regs'    => 'MahaRERA No.: ____________  ·  GST No.: ____________',
    'map'     => 'https://maps.google.com/',
];
$kr_to       = defined('ENQUIRY_EMAIL') ? ENQUIRY_EMAIL : $kr_contact['email'];


/* B — Channel partners, each with featured projects (sample data) */
$kr_partners = [
  ['enabled'=>1,'published'=>1,'sort'=>1,'slug'=>'aurum-estates','name'=>'Aurum Estates','logo'=>'assets/uploads/2026/11/Aurum-Estates-Arch-Logo-1-1-1-1024x341.png','tagline'=>'Landmark residences across South Mumbai.','projects'=>[
    ['enabled'=>1,'published'=>1,'sort'=>1,'slug'=>'signature-residences','name'=>'Signature Residences','location'=>'South Mumbai','config'=>'2 · 3 · 4 BHK','price'=>'Price on request','rera'=>'P5180000XXXX','status'=>'Under construction','writeup'=>'A landmark residential address in South Mumbai, presented with floor plans, gallery and brochure.','details'=>'Signature Residences brings together generous floor plates, double-height lobbies and uninterrupted sea-facing views. Each home is documented in full — carpet areas, payment schedule, approvals and possession timeline — so you decide with complete information.','amenities'=>['Clubhouse & lounge','Infinity pool','Private cinema','Concierge','Landscaped deck','Covered parking'],'photos'=>[]],
    ['enabled'=>1,'published'=>1,'sort'=>2,'slug'=>'aurum-crest','name'=>'Aurum Crest','location'=>'Walkeshwar','config'=>'3 · 4 BHK','price'=>'Price on request','rera'=>'P5180000XXXX','status'=>'Ready to move','writeup'=>'A boutique tower of full-floor homes on Malabar Hill’s quiet ridge.','details'=>'A small, private building with a limited number of residences, designed for families who value privacy and space. Full project documentation is available on request.','amenities'=>['Sky garden','Gym & spa','Valet parking','24×7 security'],'photos'=>[]],
  ]],
  ['enabled'=>1,'published'=>1,'sort'=>2,'slug'=>'vistara-homes','name'=>'Vistara Homes','logo'=>'assets/uploads/2026/11/Vistara-Homes-Gold-House-Logo-1-1-1-1024x341.png','tagline'=>'Thoughtfully planned homes in Mumbai’s western suburbs.','projects'=>[
    ['enabled'=>1,'published'=>1,'sort'=>1,'slug'=>'the-reflecting-court','name'=>'The Reflecting Court','location'=>'Bandra','config'=>'2 · 3 BHK','price'=>'Price on request','rera'=>'P5180000XXXX','status'=>'Under construction','writeup'=>'Courtyard-led residences with water features and a calm, green core in the heart of Bandra.','details'=>'Built around a central reflecting court, every home gets light, cross-ventilation and a green outlook. Walkable to cafés, schools and the sea link.','amenities'=>['Courtyard garden','Co-working lounge','Kids’ play area','EV charging'],'photos'=>[]],
  ]],
  ['enabled'=>1,'published'=>1,'sort'=>3,'slug'=>'marine-crest','name'=>'Marine Crest','logo'=>'assets/uploads/2026/11/Marine-Crest-Skyscraper-Waves-Logo-1-1-1-1024x341.png','tagline'=>'Sky-high living along the Worli seafront.','projects'=>[
    ['enabled'=>1,'published'=>1,'sort'=>1,'slug'=>'marine-heights','name'=>'Marine Heights','location'=>'Worli','config'=>'3 · 5 BHK','price'=>'Price on request','rera'=>'P5180000XXXX','status'=>'Under construction','writeup'=>'Tall, slender towers with sea views from every living room.','details'=>'Marine Heights offers high-floor residences with wraparound balconies, private lifts and curated amenity decks, minutes from the business districts.','amenities'=>['Sky lounge','Private lifts','Infinity pool','Wellness studio'],'photos'=>[]],
  ]],
  ['enabled'=>1,'published'=>1,'sort'=>4,'slug'=>'sapphire-landmark','name'=>'Sapphire Landmark','logo'=>'assets/uploads/2026/11/sapphire_landmark_logo_4-1-1-1-1024x341.png','tagline'=>'Lakeside communities with open space.','projects'=>[
    ['enabled'=>1,'published'=>1,'sort'=>1,'slug'=>'garden-terraces','name'=>'Garden Terraces','location'=>'Powai','config'=>'2 · 3 BHK','price'=>'Price on request','rera'=>'P5180000XXXX','status'=>'Ready to move','writeup'=>'Terrace homes overlooking landscaped gardens and the lake.','details'=>'Low-density living with large private terraces, an extensive podium garden and quick access to the express highway and metro.','amenities'=>['Podium garden','Jogging track','Sports courts','Clubhouse'],'photos'=>[]],
  ]],
  ['enabled'=>1,'published'=>1,'sort'=>5,'slug'=>'heritage-arc','name'=>'Heritage Arc','logo'=>'assets/uploads/2026/11/Heritage-Arc-Architectural-Logo-1-1-1-1024x341.png','tagline'=>'Restored and re-imagined classics.','projects'=>[
    ['enabled'=>1,'published'=>1,'sort'=>1,'slug'=>'heritage-residences','name'=>'Heritage Residences','location'=>'Malabar Hill','config'=>'3 · 4 BHK','price'=>'Price on request','rera'=>'P5180000XXXX','status'=>'Under construction','writeup'=>'Period architecture with contemporary interiors, in a leafy, established neighbourhood.','details'=>'A restoration-led project that keeps the character of the original facade while delivering modern, fully serviced homes.','amenities'=>['Heritage facade','Library lounge','Landscaped court','Concierge'],'photos'=>[]],
  ]],
  ['enabled'=>1,'published'=>1,'sort'=>6,'slug'=>'pinnacle-reserve','name'=>'Pinnacle Reserve','logo'=>'assets/uploads/2026/11/Pinnacle-Reserve-Logo-1-1-1-1024x341.png','tagline'=>'Statement towers in central Mumbai.','projects'=>[
    ['enabled'=>1,'published'=>1,'sort'=>1,'slug'=>'pinnacle-sky-villas','name'=>'Pinnacle Sky Villas','location'=>'Lower Parel','config'=>'4 · 5 BHK','price'=>'Price on request','rera'=>'P5180000XXXX','status'=>'Pre-launch','writeup'=>'Sky villas with private terraces above the city.','details'=>'Ultra-premium residences with double-height living rooms and private pools, designed for those who want the skyline to themselves.','amenities'=>['Private pool','Sky deck','Wine cellar','Helipad access'],'photos'=>[]],
  ]],
  ['enabled'=>1,'published'=>1,'sort'=>7,'slug'=>'oakline-realty','name'=>'Oakline Realty','logo'=>'assets/uploads/2026/11/Oakline-Realty-Gold-Leaf-Logo-1-1-1-1024x341.png','tagline'=>'Green, low-rise living near the coast.','projects'=>[
    ['enabled'=>1,'published'=>1,'sort'=>1,'slug'=>'oakline-gardens','name'=>'Oakline Gardens','location'=>'Juhu','config'=>'3 · 4 BHK','price'=>'Price on request','rera'=>'P5180000XXXX','status'=>'Ready to move','writeup'=>'A low-rise enclave of garden homes a short walk from Juhu beach.','details'=>'Spacious homes in a tree-lined compound with a strong sense of community and privacy.','amenities'=>['Private gardens','Swimming pool','Yoga lawn','Pet-friendly'],'photos'=>[]],
  ]],
  ['enabled'=>1,'published'=>1,'sort'=>8,'slug'=>'elegant-lotus-court','name'=>'Elegant Lotus Court','logo'=>'assets/uploads/2026/11/Elegant-Lotus-Court-Logo-2-1-1-1024x341.png','tagline'=>'Calm, well-connected family homes.','projects'=>[
    ['enabled'=>1,'published'=>1,'sort'=>1,'slug'=>'lotus-court','name'=>'Lotus Court','location'=>'Chembur','config'=>'2 · 3 BHK','price'=>'Price on request','rera'=>'P5180000XXXX','status'=>'Under construction','writeup'=>'Family homes around a lotus-themed courtyard, close to schools and transit.','details'=>'Efficient layouts, generous amenities and strong connectivity make this a dependable choice for first-time premium buyers.','amenities'=>['Lotus courtyard','Gym','Kids’ pool','Community hall'],'photos'=>[]],
  ]],
];

/* Always render the current admin-managed catalog on the homepage. */
$kr_live_partners = \App\Models\Builder::query()
    ->where('active', true)
    ->with(['projects' => fn ($query) => $query->where('active', true)->orderBy('sort_order')])
    ->orderBy('name')
    ->get()
    ->map(fn ($partner) => [
        'enabled' => 1,
        'published' => 1,
        'sort' => $partner->id,
        'slug' => $partner->slug,
        'name' => $partner->name,
        'logo' => $partner->logo_path,
        'tagline' => $partner->intro ?: 'Explore this partner’s current portfolio.',
        'projects' => $partner->projects->map(fn ($project) => [
            'enabled' => 1,
            'published' => 1,
            'sort' => $project->sort_order,
            'slug' => $project->slug,
            'name' => $project->name,
            'location' => $project->location,
            'config' => $project->configuration,
            'price' => $project->starting_price,
            'rera' => $project->rera_number,
            'status' => $project->status,
            'writeup' => $project->summary,
            'details' => $project->overview,
            'amenities' => $project->highlights ?? [],
            'photos' => array_values(array_filter(array_merge([$project->hero_image], $project->gallery_images ?? []))),
        ])->all(),
    ])->all();
if ($kr_live_partners) $kr_partners = $kr_live_partners;

/* S — Our Services (CMS records) */
$kr_services = [
    ['enabled'=>1,'published'=>1,'sort'=>1,'title'=>'Property showcasing','text'=>'Curated project presentations with galleries, brochures, configurations and RERA details.','slug'=>'property-showcasing'],
    ['enabled'=>1,'published'=>1,'sort'=>2,'title'=>'Channel partner network','text'=>'A trusted network of developers and partners, each with their own dedicated project page.','slug'=>'channel-partner-network'],
    ['enabled'=>1,'published'=>1,'sort'=>3,'title'=>'Resale & investment advisory','text'=>'Guidance on resale, rental and investment opportunities across Mumbai’s prime micro-markets.','slug'=>'resale-investment-advisory'],
    ['enabled'=>1,'published'=>1,'sort'=>4,'title'=>'Site visits & closure support','text'=>'Appointments, negotiations and documentation, handled end to end by one point of contact.','slug'=>'site-visits-closure-support'],
];
$S = kr_live($kr_services);

if (!function_exists('kr_render_services')) {
function kr_render_services(array $S) {
    if (!$S) return;
    $rom  = ['I','II','III','IV','V','VI','VII','VIII'];
    $icons = [
        '<path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6"/>',
        '<circle cx="12" cy="7" r="3"/><circle cx="5" cy="17" r="2.5"/><circle cx="19" cy="17" r="2.5"/><path d="M10 9.5L6.5 15M14 9.5l3.5 5.5M7.5 17h9"/>',
        '<path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/><path d="M4 6l6-3 6 5 5-4"/>',
        '<path d="M12 21s-6-5.2-6-10a6 6 0 0112 0c0 4.8-6 10-6 10z"/><circle cx="12" cy="11" r="2"/>',
    ];
    echo '<div class="kr-svc-grid">';
    foreach ($S as $i => $s) {
        echo '<a class="kr-svc" href="' . kr_e(url('services.php#' . $s['slug'])) . '">'
           . '<span class="kr-svc-top"><span class="kr-svc-no">' . ($rom[$i] ?? ($i + 1)) . '</span>'
           . '<svg viewBox="0 0 24 24" aria-hidden="true">' . $icons[$i % 4] . '</svg></span>'
           . '<h3>' . kr_e($s['title']) . '</h3><p>' . kr_e($s['text']) . '</p>'
           . '<span class="kr-svc-more">Explore <i>→</i></span></a>';
    }
    echo '</div>';
}
}

/* What We Offer */
if (!function_exists('kr_render_offer')) {
function kr_render_offer() {
    $items = [
        ['Verified partners','Every developer is checked, documented and RERA aware before they appear here.','<path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3z"/><path d="M8.5 12l2.5 2.5L15.5 10"/>'],
        ['Curated shortlists','A handful of homes that fit your brief — never an overwhelming list.','<circle cx="12" cy="12" r="9"/><path d="M15.5 8.5l-2 5-5 2 2-5 5-2z"/>'],
        ['Complete documentation','Galleries, brochures, configurations and approvals, shown up front.','<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 12h6M9 16h6"/>'],
        ['One point of contact','Visits, negotiation and paperwork handled by one team, to possession.','<circle cx="8" cy="15" r="4"/><path d="M11 12l9-9M16 7l3 3M14 9l2 2"/>'],
    ]; ?>
<div class="kr-offer" id="what-we-offer"><div class="kr-offer-in">
  <span class="kr-eb">What We Offer</span>
  <h2>A calmer way to <em>buy well.</em></h2>
  <div class="kr-offer-grid">
    <?php foreach ($items as $it): ?>
    <div class="kr-offer-item"><svg viewBox="0 0 24 24" aria-hidden="true"><?= $it[2] ?></svg><h3><?= kr_e($it[0]) ?></h3><p><?= kr_e($it[1]) ?></p></div>
    <?php endforeach; ?>
  </div>
</div></div>
<?php }
}


/* C — Subscription packages (CMS records). 'sort' = position set by admin (1 = first). */
$kr_packages = [
    ['enabled'=>1,'published'=>1,'sort'=>1,'code'=>'KRT001','name'=>'Essential','desc'=>'Add a short rich-text description of what this package includes.','amount'=>'₹ 00,000','validity'=>'6 months','featured'=>0,
     'downloads'=>[['Contract attachment (PDF)','assets/downloads/contract.pdf'],['Terms & Conditions (PDF)','assets/downloads/terms.pdf']]],
    ['enabled'=>1,'published'=>1,'sort'=>2,'code'=>'KRT002','name'=>'Preferred','desc'=>'Add a short rich-text description of what this package includes.','amount'=>'₹ 00,000','validity'=>'12 months','featured'=>1,
     'downloads'=>[['Contract attachment (PDF)','assets/downloads/contract.pdf'],['Terms & Conditions (PDF)','assets/downloads/terms.pdf']]],
    ['enabled'=>1,'published'=>1,'sort'=>3,'code'=>'KRT003','name'=>'Signature','desc'=>'Add a short rich-text description of what this package includes.','amount'=>'₹ 00,000','validity'=>'24 months','featured'=>0,
     'downloads'=>[['Contract attachment (PDF)','assets/downloads/contract.pdf'],['Terms & Conditions (PDF)','assets/downloads/terms.pdf']]],
];
$kr_package_limit = 3;   // home page shows the first N enabled packages
$kr_partner_page  = 6;   // 3 columns × 2 rows; the rest sit behind "Load More"
$C = array_slice(kr_live($kr_packages), 0, $kr_package_limit);

/* Home packages: same 3-column design as packages.php */
$kr_pdf_svg = '<svg aria-hidden="true" class="e-font-icon-svg e-fas-file-pdf" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M181.9 256.1c-5-16-4.9-46.9-2-46.9 8.4 0 7.6 36.9 2 46.9zm-1.7 47.2c-7.7 20.2-17.3 43.3-28.4 62.7 18.3-7 39-17.2 62.9-21.9-12.7-9.6-24.9-23.4-34.5-40.8zM86.1 428.1c0 .8 13.2-5.4 34.9-40.2-6.7 6.3-29.1 24.5-34.9 40.2zM248 160h136v328c0 13.3-10.7 24-24 24H24c-13.3 0-24-10.7-24-24V24C0 10.7 10.7 0 24 0h200v136c0 13.2 10.8 24 24 24zm-8 171.8c-20-12.2-33.3-29-42.7-53.8 4.5-18.5 11.6-46.6 6.2-64.2-4.7-29.4-42.4-26.5-47.8-6.8-5 18.3-.4 44.1 8.1 77-11.6 27.6-28.7 64.6-40.8 85.8-.1 0-.1.1-.2.1-27.1 13.9-73.6 44.5-54.5 68 5.6 6.9 16 10 21.5 10 17.9 0 35.7-18 61.1-61.8 25.8-8.5 54.1-19.1 79-23.2 21.7 11.8 47.1 19.5 64 19.5 29.2 0 31.2-32 19.7-43.4-13.9-13.6-54.3-9.7-73.6-7.2zM377 105L279 7c-4.5-4.5-10.6-7-17-7h-6v128h128v-6.1c0-6.3-2.5-12.4-7-16.9zm-74.1 255.3c4.1-2.7-2.5-11.9-42.8-9 37.1 15.8 42.8 9 42.8 9z"></path></svg>';

/* Elementor widget ID-s are the same as packages.php, so the same CSS styles them. */
$kr_pk_cards = [
  ['id'=>'75a3349d','head'=>'4411398f','code'=>'KRT001','name'=>'Essential','amount'=>'₹ 00,000','validity'=>'6 months',
   'w'=>['6c73e84f','3a5bfd38','39dab9f9'],'body'=>'683d50bf','row'=>'666c7500','a'=>['5e574e9','7133dcdb','1736e418'],'v'=>['6173801a','44b99869','cb5ad03'],
   'dlh'=>'5ed84ee6','dl'=>'146e4da3','acts'=>'5a80a145','b1'=>'5ebda5f3','b2'=>'65ad7f02'],
  ['id'=>'5f967cb0','head'=>'278184a7','code'=>'KRT002','name'=>'Preferred','amount'=>'₹ 00,000','validity'=>'12 months',
   'w'=>['64dafda2','78ccec20','23f2f1de'],'body'=>'49e1d4be','row'=>'5e1c8687','a'=>['469171fe','6a0e3cd7','5582e4b2'],'v'=>['458c028d','7da76604','39925368'],
   'dlh'=>'5dba9cc2','dl'=>'67900936','acts'=>'35aa280c','b1'=>'425cacca','b2'=>'3834caca'],
  ['id'=>'5af43819','head'=>'4a6b50d','code'=>'KRT003','name'=>'Signature','amount'=>'₹ 00,000','validity'=>'24 months',
   'w'=>['7e89ae59','54cfcf58','89c4cc9'],'body'=>'674b9aa0','row'=>'79887c0f','a'=>['50b59973','52b74d43','79045306'],'v'=>['510d7db1','691a4a9e','39ff2505'],
   'dlh'=>'1d9a7621','dl'=>'58bd06f6','acts'=>'3d2f8224','b1'=>'40f20717','b2'=>'16f33675'],
];

if (!function_exists('kr_con')) {
function kr_con($id, $inner, $extra = '', $settings = '') {
    return '<div class="elementor-element elementor-element-' . $id . ' ' . $extra . 'e-con-full e-flex e-con e-child" data-id="' . $id . '" data-element_type="container" data-e-type="container"' . $settings . '>' . $inner . '</div>';
}
function kr_wid($id, $type, $inner) {
    return '<div class="elementor-element elementor-element-' . $id . ' elementor-widget elementor-widget-' . $type . '" data-id="' . $id . '" data-element_type="widget" data-e-type="widget" data-widget_type="' . $type . '.default"><div class="elementor-widget-container">' . $inner . '</div></div>';
}
function kr_btn($id, $href, $label) {
    return kr_wid($id, 'button', '<div class="elementor-button-wrapper"><a class="elementor-button elementor-button-link elementor-size-sm" href="' . $href . '"><span class="elementor-button-content-wrapper"><span class="elementor-button-text">' . $label . '</span></span></a></div>');
}

function kr_render_pk_cards(array $cards, $pdf) {
    echo '<div class="elementor-element elementor-element-b1a397a e-grid e-con-full e-con e-child" data-id="b1a397a" data-element_type="container" data-e-type="container">';
    foreach ($cards as $c) {
        $dl = '<ul class="elementor-icon-list-items">'
            . '<li class="elementor-icon-list-item"><a href="#"><span class="elementor-icon-list-icon">' . $pdf . '</span><span class="elementor-icon-list-text">Contract attachment (PDF)</span></a></li>'
            . '<li class="elementor-icon-list-item"><a href="#"><span class="elementor-icon-list-icon">' . $pdf . '</span><span class="elementor-icon-list-text">Terms &amp; Conditions (PDF)</span></a></li></ul>';
        $head = kr_con($c['head'],
            kr_wid($c['w'][0], 'heading', '<p class="elementor-heading-title elementor-size-default">' . kr_e($c['code']) . '</p>')
          . kr_wid($c['w'][1], 'heading', '<h3 class="elementor-heading-title elementor-size-default">' . kr_e($c['name']) . '</h3>')
          . kr_wid($c['w'][2], 'text-editor', 'Add a short rich-text description of what this package includes.'));
        $row = kr_con($c['row'],
            kr_con($c['a'][0], kr_wid($c['a'][1], 'heading', '<p class="elementor-heading-title elementor-size-default">Amount</p>') . kr_wid($c['a'][2], 'heading', '<div class="elementor-heading-title elementor-size-default">' . kr_e($c['amount']) . '</div>'))
          . kr_con($c['v'][0], kr_wid($c['v'][1], 'heading', '<p class="elementor-heading-title elementor-size-default">Validity</p>') . kr_wid($c['v'][2], 'heading', '<div class="elementor-heading-title elementor-size-default">' . kr_e($c['validity']) . '</div>')));
        $acts = kr_con($c['acts'],
            kr_btn($c['b1'], kr_e(url('packages.php#enrol')), 'Enrol Me')
          . kr_btn($c['b2'], kr_e(url('#request-a-call')), 'Request a Call'));
        $body = kr_con($c['body'],
            $row
          . kr_wid($c['dlh'], 'heading', '<p class="elementor-heading-title elementor-size-default">Downloads</p>')
          . '<div class="elementor-element elementor-element-' . $c['dl'] . ' elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="' . $c['dl'] . '" data-element_type="widget" data-e-type="widget" data-widget_type="icon-list.default"><div class="elementor-widget-container">' . $dl . '</div></div>'
          . $acts);
        echo kr_con($c['id'], $head . $body, 'animated-slow elementor-invisible ', ' data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeInUp&quot;}"');
    }
    echo '</div>';
}

function kr_render_packages(array $C) {
    if (!$C) return;
    echo '<div class="kr-pk-grid">';
    foreach ($C as $c) {
        echo '<div class="kr-pk' . (!empty($c['featured']) ? ' is-f' : '') . '">'
           . '<span class="kr-pk-code">' . kr_e($c['code']) . '</span>'
           . '<h3>' . kr_e($c['name']) . '</h3>'
           . '<p class="kr-pk-desc">' . kr_e($c['desc']) . '</p>'
           . '<div class="kr-pk-row"><div><small>Amount</small><strong>' . kr_e($c['amount']) . '</strong></div>'
           . '<div><small>Validity</small><strong>' . kr_e($c['validity']) . '</strong></div></div>';
        $dl = array_filter($c['downloads'] ?? [], function ($d) { return !empty($d[1]); });
        if ($dl) {
            echo '<div class="kr-pk-dl"><small>Downloads</small><ul>';
            foreach ($dl as $d) {
                echo '<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h8l5 5v15H6z"/><path d="M14 2v5h5M9 14h6M9 18h6"/></svg>'
                   . '<a href="' . kr_e(url($d[1])) . '" target="_blank" rel="noopener">' . kr_e($d[0]) . '</a></li>';
            }
            echo '</ul></div>';
        }
        $msg = 'Package: ' . $c['name'] . ' (' . $c['code'] . ')';
        echo '<div class="kr-pk-acts">'
           . '<a class="kr-b kr-b-fill" href="' . kr_e(url('enrol.php?package=' . $c['code'])) . '">Enrol Me</a>'
           . '<a class="kr-b kr-b-line" href="#request-a-call" data-rac data-interest="Package" data-msg="' . kr_e($msg) . '">Request a Call</a>'
           . '</div></div>';
    }
    echo '</div>';
}
}

/* Partner logo cards: original card markup is reused so the existing design stays. */
if (!function_exists('kr_render_partner_cards')) {
function kr_render_partner_cards(array $P, $per) {
    static $tpl = null;
    if ($tpl === null) { $tpl = <<<'TPL'
<div class="elementor-element elementor-element-50d5f303 e-con-full animated-slow e-flex elementor-invisible e-con e-child" data-id="50d5f303" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeInUp&quot;,&quot;animation_delay&quot;:__DELAY__}">
				<div class="elementor-element elementor-element-20f6c20a elementor-widget elementor-widget-image" data-id="20f6c20a" data-element_type="widget" data-e-type="widget" data-widget_type="image.default">
				<div class="elementor-widget-container">
															__IMG__															</div>
				</div>
				</div>
TPL;
    }
    foreach ($P as $i => $p) {
        $img = '<a href="' . kr_e(url('builders/' . $p['slug'])) . '" aria-label="View ' . kr_e($p['name']) . ' profile"><img decoding="async" width="1024" height="341" src="' . kr_e(url($p['logo'])) . '" class="attachment-large size-large" alt="' . kr_e($p['name']) . '" loading="lazy"></a>';
        $h = str_replace(['__IMG__', '__DELAY__'], [$img, ($i % $per) * 80], $tpl);
        $cls = 'kr-pcard' . ($i >= $per ? ' kr-hide' : '');
        $h = preg_replace('/class="/', 'data-slug="' . kr_e($p['slug']) . '" class="' . $cls . ' ', $h, 1);
        echo $h . "\n";
    }
}
function kr_render_more($total, $per) {
    if ($total <= $per) return;
    echo '<div class="kr-more-wrap"><button type="button" class="kr-b kr-b-line" id="kr-more" data-step="' . (int)$per . '">Load More</button></div>';
}
}

$P  = kr_live($kr_partners);
$kr_modal_data = [];
foreach ($P as $pi => $p) {
    $P[$pi]['projects'] = kr_live($p['projects']);
    foreach ($P[$pi]['projects'] as $j => $pr) {
        $photos = array_values(array_filter($pr['photos'], 'kr_has'));
        $P[$pi]['projects'][$j]['photos'] = $photos;
        $wa = kr_wa($kr_contact['wa'], 'Hello, I am interested in ' . $pr['name'] . ' (' . $pr['location'] . ') listed on KSHETRAM REALTY. Kindly share further details.');
        $P[$pi]['projects'][$j]['wa'] = $wa;
        $kr_modal_data[$pr['slug']] = array_merge($pr, ['partner' => $p['name'], 'wa' => $wa, 'page' => url('project.php?slug=' . $pr['slug']),
            'photos' => array_map('kr_asset', $photos)]);
    }
}

/* ------------------------------------------------------------------ Request-a-Call handler */
$kr_errors = []; $kr_old = ['name'=>'','mobile'=>'','email'=>'','interest'=>'Property','time'=>'Morning','message'=>''];
$kr_sent = isset($_GET['sent']);
if (request()->isMethod('post') && request()->has('form_fields')) {
    $f = request()->input('form_fields', []);
    foreach ($kr_old as $k => $_) { $kr_old[$k] = trim((string)($f[$k] ?? '')); }
    if (request()->filled('website')) { exit; }                       // honeypot
    if (mb_strlen($kr_old['name']) < 2) $kr_errors[] = 'Please enter your full name.';
    if (!preg_match('/^[+0-9][0-9\s\-]{8,16}$/', $kr_old['mobile'])) $kr_errors[] = 'Please enter a valid mobile number.';
    if ($kr_old['email'] !== '' && !filter_var($kr_old['email'], FILTER_VALIDATE_EMAIL)) $kr_errors[] = 'Please enter a valid email address.';
    if (empty($f['consent'])) $kr_errors[] = 'Please accept the consent to be contacted.';
    if (!$kr_errors) {
        $body = "Name: {$kr_old['name']}\nMobile: {$kr_old['mobile']}\nEmail: {$kr_old['email']}\nInterested in: {$kr_old['interest']}\nPreferred time: {$kr_old['time']}\nMessage: {$kr_old['message']}\n";
        $from = preg_replace('/[\r\n]+/', '', $kr_old['email']);
        @mail($kr_to, 'Request a Call — KSHETRAM REALTY', $body, 'Reply-To: ' . ($from ?: $kr_to));
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?sent=1#request-a-call');
        exit;
    }
}

$kr_s_home = require resource_path('views/frontend/styles/index.php');
$kr_s_pk   = require resource_path('views/frontend/styles/packages.php');
$page = [
    'key'   => 'home',
    'title' => 'Kshetram Realty',
    'post_id' => 606,
    'body_class' => 'home wp-singular page-template-default page page-id-606 wp-embed-responsive wp-theme-astra ast-desktop ast-page-builder-template ast-no-sidebar astra-4.14.3 group-blog ast-single-post ast-inherit-site-logo-transparent ast-hfb-header elementor-default elementor-kit-6 elementor-page elementor-page-606',
    'styles' => (is_array($kr_s_home) && is_array($kr_s_pk)) ? array_merge($kr_s_home, $kr_s_pk) : ((string)$kr_s_home . (string)$kr_s_pk),
];
?>
@include('frontend.partials.head')
<?php
?>
@include('frontend.partials.header')
<?php
?>

			<div id="content" class="site-content">
		<div class="ast-container">
		

	<div id="primary" class="content-area primary">

		
					<main id="main" class="site-main">
				<article class="post-606 page type-page status-publish ast-article-single" id="post-606" itemtype="https://schema.org/CreativeWork" itemscope="itemscope">
	
				<header class="entry-header ast-no-thumbnail ast-no-title ast-header-without-markup">
							</header> <!-- .entry-header -->
		
<div class="entry-content clear" itemprop="text">

	
			<div data-elementor-type="wp-page" data-elementor-id="606" class="elementor elementor-606" data-elementor-post-type="page">
				<div class="elementor-element elementor-element-29c64995 e-con-full e-flex e-con e-parent" data-id="29c64995" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}" style="background-image:url('/assets/uploads/2026/11/Luxury-Waterfront-Tower-at-Sunset-1-1-1-1-1-1.png')!important;background-position:center right!important;background-repeat:no-repeat!important;background-size:cover!important">
		<div class="elementor-element elementor-element-632f63e2 e-flex e-con-boxed e-con e-child" data-id="632f63e2" data-element_type="container" data-e-type="container">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-6c48fd20 e-con-full e-flex e-con e-child" data-id="6c48fd20" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-4c5bea0d e-con-full e-flex e-con e-child" data-id="4c5bea0d" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-3e89565d e-con-full e-flex e-con e-child" data-id="3e89565d" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-1ff2307e e-con-full e-flex e-con e-child" data-id="1ff2307e" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-4b6c319d elementor-widget elementor-widget-heading" data-id="4b6c319d" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Mumbai · Real Estate · Channel Partner Network</p>				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-680875e1 e-con-full e-flex e-con e-child" data-id="680875e1" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-18880c31 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="18880c31" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default">Homes of distinction,</h1>				</div>
				</div>
				<div class="elementor-element elementor-element-63445ee8 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="63445ee8" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:200}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default"><em>curated with trust.</em></h1>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-6fe4636d elementor-widget__width-initial animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="6fe4636d" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:300}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									A private real estate office for Mumbai. Every channel partner, project and package is presented with clarity, documented properly and shown first to buyers who are genuinely looking.								</div>
				</div>
		<div class="elementor-element elementor-element-4a145aa4 e-con-full e-flex e-con e-child" data-id="4a145aa4" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-25bd1f91 animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="25bd1f91" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="#partners">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">Explore Partners</span>
					</span>
					</a>
				</div>
								</div>
				</div>
				<div class="elementor-element elementor-element-13a5ec55 animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="13a5ec55" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:150}" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="#packages">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">View Packages</span>
					</span>
					</a>
				</div>
								</div>
				</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-780d0f84 e-con-full e-flex e-con e-child" data-id="780d0f84" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-1417a5a0 e-con-full e-flex e-con e-child" data-id="1417a5a0" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-37c0ee3 elementor-widget elementor-widget-heading" data-id="37c0ee3" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Trusted partners · Curated projects · RERA aware</p>				</div>
				</div>
				</div>
					</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-5e46169a e-flex e-con-boxed e-con e-parent" data-id="5e46169a" data-element_type="container" data-e-type="container" id="about" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-78d7526d e-con-full e-flex e-con e-child" data-id="78d7526d" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-1de5f737 e-con-full e-flex e-con e-child" data-id="1de5f737" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-2c70f820 e-con-full e-flex e-con e-child" data-id="2c70f820" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-6d4dcd2f e-con-full e-flex e-con e-child" data-id="6d4dcd2f" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-2fc39eee elementor-widget elementor-widget-heading" data-id="2fc39eee" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">About Us</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-144bf31d animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="144bf31d" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">Built on relationships.<br><em>Not on volume — on trust.</em></h2>				</div>
				</div>
		<div class="elementor-element elementor-element-cdaed78 e-con-full e-flex e-con e-child" data-id="cdaed78" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-4c1a2669 animated-slow elementor-widget__width-initial elementor-widget-mobile__width-inherit elementor-invisible elementor-widget elementor-widget-text-editor" data-id="4c1a2669" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>KSHETRAM REALTY was founded on one belief: a property decision is among the most personal a family will make, and it deserves a partner who treats it that way. We bring developers, channel partners and discerning buyers together — with transparency at every step.</p>								</div>
				</div>
				<div class="elementor-element elementor-element-3d1637c6 animated-slow elementor-widget__width-initial elementor-widget-mobile__width-inherit elementor-invisible elementor-widget elementor-widget-text-editor" data-id="3d1637c6" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:200}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>That is slower than a portal, and it is meant to be. A buyer who reads one of our project entries arrives already knowing the property, the developer and the paperwork, and deals with the same team from the first call to possession.</p>								</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-7f96b09b e-con-full e-flex e-con e-child" data-id="7f96b09b" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-1c0dd8ce e-con-full e-flex e-con e-child" data-id="1c0dd8ce" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-52680689 elementor-widget elementor-widget-heading" data-id="52680689" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h4 class="elementor-heading-title elementor-size-default">Our Vision</h4>				</div>
				</div>
				<div class="elementor-element elementor-element-580f67f0 elementor-widget elementor-widget-heading" data-id="580f67f0" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">To be Mumbai's most trusted property network</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-40fcc202 elementor-widget elementor-widget-heading" data-id="40fcc202" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default"><a href="<?= url('about.php') ?>" style="color:#462D05">About the office</a></p>				</div>
				</div>
				</div>
		<div class="kr-about-cta-row">
			<a class="kr-about-cta-btn" href="<?= url('explore-opportunities.php') ?>">Explore Opportunities</a>
			<a class="kr-about-cta-btn" href="<?= url('channel-partners.php') ?>">Explore Partners</a>
			<a class="kr-about-cta-btn" href="<?= url('packages.php') ?>">View Packages</a>
			<a class="kr-about-cta-btn" href="<?= url('contact.php') ?>">Request a Call</a>
		</div>
				</div>
		<div class="elementor-element elementor-element-22d9d00c e-con-full e-flex e-con e-child" data-id="22d9d00c" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-25f513c3 e-con-full animated-slow e-flex elementor-invisible e-con e-child" data-id="25f513c3" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeIn&quot;}">
		<div class="elementor-element elementor-element-441bca9a e-con-full e-flex e-con e-child" data-id="441bca9a" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="elementor-element elementor-element-6a4c7e99 elementor-widget elementor-widget-heading" data-id="6a4c7e99" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Est. Mumbai · KSHETRAM REALTY LLP</p>				</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-7766fe8d e-con-full animated-slow e-flex elementor-invisible e-con e-child" data-id="7766fe8d" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeInUp&quot;}">
				</div>
				</div>
				</div>
					</div>
				</div>
				<?php kr_render_offer(); ?>
				<div class="elementor-element elementor-element-23274441 e-flex e-con-boxed e-con e-parent" data-id="23274441" data-element_type="container" data-e-type="container" id="how-we-work" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-64b27414 e-con-full e-flex e-con e-child" data-id="64b27414" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-6c5fb5bc e-con-full e-transform animated-slow e-flex elementor-invisible e-con e-child" data-id="6c5fb5bc" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;_transform_rotateZ_effect&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:-3,&quot;sizes&quot;:[]},&quot;animation&quot;:&quot;fadeInUp&quot;,&quot;_transform_rotateZ_effect_tablet&quot;:{&quot;unit&quot;:&quot;deg&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;_transform_rotateZ_effect_mobile&quot;:{&quot;unit&quot;:&quot;deg&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]}}">
				<div class="elementor-element elementor-element-78f3584a elementor-widget elementor-widget-heading" data-id="78f3584a" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">KSHETRAM · Project No. 01</p>				</div>
				</div>
		<div class="elementor-element elementor-element-2da50c07 e-con-full e-flex e-con e-child" data-id="2da50c07" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-173e6c4b elementor-widget elementor-widget-heading" data-id="173e6c4b" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h4 class="elementor-heading-title elementor-size-default">Signature Residences</h4>				</div>
				</div>
				<div class="elementor-element elementor-element-f00173 elementor-widget elementor-widget-text-editor" data-id="f00173" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									A landmark residential address in South Mumbai, presented with floor plans, gallery and brochure.								</div>
				</div>
		<div class="elementor-element elementor-element-6a16e81d e-con-full e-flex e-con e-child" data-id="6a16e81d" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-7aafb5b elementor-widget elementor-widget-heading" data-id="7aafb5b" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Developer</p>				</div>
				</div>
				<div class="elementor-element elementor-element-795aa5e8 elementor-widget elementor-widget-text-editor" data-id="795aa5e8" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Partner developer, RERA registered								</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-26e0ae48 e-con-full e-flex e-con e-child" data-id="26e0ae48" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-7b9b819b elementor-widget elementor-widget-heading" data-id="7b9b819b" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Configuration</p>				</div>
				</div>
				<div class="elementor-element elementor-element-2f8335da elementor-widget elementor-widget-text-editor" data-id="2f8335da" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									2 · 3 · 4 BHK								</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-4c7cf0b0 e-con-full e-flex e-con e-child" data-id="4c7cf0b0" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-39bc250 elementor-widget elementor-widget-heading" data-id="39bc250" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Price</p>				</div>
				</div>
				<div class="elementor-element elementor-element-1b23c242 elementor-widget elementor-widget-text-editor" data-id="1b23c242" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Price on request								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-3b248b95 e-con-full e-flex e-con e-child" data-id="3b248b95" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-25f1c734 e-con-full e-flex e-con e-child" data-id="25f1c734" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-465ee0e2 e-con-full e-flex e-con e-child" data-id="465ee0e2" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-250221d5 elementor-widget elementor-widget-heading" data-id="250221d5" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">How We Work</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-790e96cd animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="790e96cd" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">Every property gets an entry, <em>not a listing.</em></h2>				</div>
				</div>
		<div class="elementor-element elementor-element-79b24a76 e-con-full e-flex e-con e-child" data-id="79b24a76" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-2bb80b63 e-con-full animated-slow e-flex elementor-invisible e-con e-child" data-id="2bb80b63" data-element_type="container" data-e-type="container" data-settings="{&quot;animation&quot;:&quot;fadeInUp&quot;}">
				<div class="elementor-element elementor-element-600ac304 elementor-widget__width-initial elementor-widget elementor-widget-heading" data-id="600ac304" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">1</p>				</div>
				</div>
		<div class="elementor-element elementor-element-23f7f261 e-con-full e-flex e-con e-child" data-id="23f7f261" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-574df122 elementor-widget elementor-widget-heading" data-id="574df122" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h3 class="elementor-heading-title elementor-size-default">Understood in person</h3>				</div>
				</div>
				<div class="elementor-element elementor-element-df27f18 elementor-widget elementor-widget-text-editor" data-id="df27f18" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									We begin with a conversation, to know what you are really looking for and why.								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-7cb01512 e-con-full animated-slow e-flex elementor-invisible e-con e-child" data-id="7cb01512" data-element_type="container" data-e-type="container" data-settings="{&quot;animation&quot;:&quot;fadeInUp&quot;}">
				<div class="elementor-element elementor-element-1dbba6e4 elementor-widget__width-initial elementor-widget elementor-widget-heading" data-id="1dbba6e4" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">2</p>				</div>
				</div>
		<div class="elementor-element elementor-element-5e3a5246 e-con-full e-flex e-con e-child" data-id="5e3a5246" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-6013e14b elementor-widget elementor-widget-heading" data-id="6013e14b" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h3 class="elementor-heading-title elementor-size-default">Curated, never crowded</h3>				</div>
				</div>
				<div class="elementor-element elementor-element-e10789e elementor-widget elementor-widget-text-editor" data-id="e10789e" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									A short list from our partner projects, matched to your needs, budget and timeline.								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-ccaad4d e-con-full animated-slow e-flex elementor-invisible e-con e-child" data-id="ccaad4d" data-element_type="container" data-e-type="container" data-settings="{&quot;animation&quot;:&quot;fadeInUp&quot;}">
				<div class="elementor-element elementor-element-3c48551 elementor-widget__width-initial elementor-widget elementor-widget-heading" data-id="3c48551" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">3</p>				</div>
				</div>
		<div class="elementor-element elementor-element-64f9cdd9 e-con-full e-flex e-con e-child" data-id="64f9cdd9" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-52c2225d elementor-widget elementor-widget-heading" data-id="52c2225d" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h3 class="elementor-heading-title elementor-size-default">Presented with clarity</h3>				</div>
				</div>
				<div class="elementor-element elementor-element-5e19f917 elementor-widget elementor-widget-text-editor" data-id="5e19f917" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Complete project details, galleries, configurations and RERA information, up front.								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-6ba34a3 e-con-full animated-slow e-flex elementor-invisible e-con e-child" data-id="6ba34a3" data-element_type="container" data-e-type="container" data-settings="{&quot;animation&quot;:&quot;fadeInUp&quot;}">
				<div class="elementor-element elementor-element-5247283 elementor-widget__width-initial elementor-widget elementor-widget-heading" data-id="5247283" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">4</p>				</div>
				</div>
		<div class="elementor-element elementor-element-255d7348 e-con-full e-flex e-con e-child" data-id="255d7348" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-545710c0 elementor-widget elementor-widget-heading" data-id="545710c0" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h3 class="elementor-heading-title elementor-size-default">Supported until the keys</h3>				</div>
				</div>
				<div class="elementor-element elementor-element-7033f914 elementor-widget elementor-widget-text-editor" data-id="7033f914" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									One team handles visits, negotiation, paperwork and every follow-up after.								</div>
				</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-20427200 e-con-full e-flex e-con e-child" data-id="20427200" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-124feb04 animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="124feb04" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="<?= url('#request-a-call') ?>">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">Request a Call</span>
					</span>
					</a>
				</div>
								</div>
				</div>
				<div class="elementor-element elementor-element-6cce71ce elementor-widget elementor-widget-heading" data-id="6cce71ce" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default"><a href="#how-we-work" style="color:#462D05">The process, step by step</a></p>				</div>
				</div>
				</div>
				</div>
				</div>
					</div>
				</div>
				<div class="elementor-element elementor-element-201fb88e e-flex e-con-boxed e-con e-parent" data-id="201fb88e" data-element_type="container" data-e-type="container" id="services" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-48563cbe e-con-full e-flex e-con e-child" data-id="48563cbe" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-18d3d705 e-con-full animated-slow e-flex elementor-invisible e-con e-child" data-id="18d3d705" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;animation&quot;:&quot;fadeIn&quot;}">
				</div>
		<div class="elementor-element elementor-element-9031256 e-con-full e-flex e-con e-child" data-id="9031256" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-60eac153 e-con-full e-flex e-con e-child" data-id="60eac153" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-5ac48ba7 e-con-full e-flex e-con e-child" data-id="5ac48ba7" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-1dc73b89 elementor-widget elementor-widget-heading" data-id="1dc73b89" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Our Services</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-d544f85 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="d544f85" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">Four things, done by the same <em>one team.</em></h2>				</div>
				</div>
		<?php kr_render_services($S); ?>
				</div>
				</div>
					</div>
				</div>
				<div class="elementor-element elementor-element-77e925e9 e-flex e-con-boxed e-con e-parent" data-id="77e925e9" data-element_type="container" data-e-type="container" id="partners" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-554aeaff e-con-full e-flex e-con e-child" data-id="554aeaff" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-6127e67a e-con-full e-flex e-con e-child" data-id="6127e67a" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-18e6fb0e e-con-full e-flex e-con e-child" data-id="18e6fb0e" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-1c9bfd0c elementor-widget elementor-widget-heading" data-id="1c9bfd0c" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Our Channel Partners</p>				</div>
				</div>
		<div class="elementor-element elementor-element-699b5139 e-con-full e-flex e-con e-child" data-id="699b5139" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				</div>
				<div class="elementor-element elementor-element-42691a25 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="42691a25" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">We work with Mumbai’s most trusted developers</h2>				</div>
				</div>
				<div class="elementor-element elementor-element-749fbff1 elementor-widget__width-initial elementor-widget elementor-widget-text-editor" data-id="749fbff1" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>Every partner is verified, documented and RERA aware, so buyers see only projects they can rely on.</p>								</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-5d276a1 e-con-full e-flex e-con e-child" data-id="5d276a1" data-element_type="container" data-e-type="container">
<?php kr_render_partner_cards($P, $kr_partner_page); ?>
</div>
<?php kr_render_more(count($P), $kr_partner_page); ?>
					</div>
				</div>
				<div data-elementor-type="wp-page" data-elementor-id="723" class="elementor elementor-723">
				<div class="elementor-element elementor-element-196c3c01 e-flex e-con-boxed e-con e-parent" data-id="196c3c01" data-element_type="container" data-e-type="container" id="packages" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-412a77bf e-con-full e-flex e-con e-child" data-id="412a77bf" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-4a488fa4 e-con-full e-flex e-con e-child" data-id="4a488fa4" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-74424529 e-con-full e-flex e-con e-child" data-id="74424529" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-16ab0575 e-con-full e-flex e-con e-child" data-id="16ab0575" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-7ddceaba elementor-widget elementor-widget-heading" data-id="7ddceaba" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Packages</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-13f4047a animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="13f4047a" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">Subscribe, and what it <em>buys you.</em></h2>				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-7dcf8ff1 e-con-full e-flex e-con e-child" data-id="7dcf8ff1" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-db3fc8f animated-slow elementor-invisible elementor-widget elementor-widget-text-editor" data-id="db3fc8f" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;,&quot;_animation_delay&quot;:200}" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Every package shows what it includes, the subscription amount and its validity, with the contract and terms available to download. Enrol by enquiry, or pay online.								</div>
				</div>
				</div>
				</div>
		<?php kr_render_pk_cards($kr_pk_cards, $kr_pdf_svg); ?>
					</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-361a78ef e-flex e-con-boxed e-con e-parent" data-id="361a78ef" data-element_type="container" data-e-type="container" id="request-a-call" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
					<div class="e-con-inner">
		<div class="elementor-element elementor-element-1060fe02 e-con-full e-flex e-con e-child" data-id="1060fe02" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-c10a371 e-con-full e-flex e-con e-child" data-id="c10a371" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-6398e05d e-con-full e-flex e-con e-child" data-id="6398e05d" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-4dc4fbb9 e-con-full e-flex e-con e-child" data-id="4dc4fbb9" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				</div>
				<div class="elementor-element elementor-element-71deb04e elementor-widget elementor-widget-heading" data-id="71deb04e" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Request a Call · Contact Us</p>				</div>
				</div>
				</div>
				<div class="elementor-element elementor-element-70b6c079 animated-slow elementor-invisible elementor-widget elementor-widget-heading" data-id="70b6c079" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h2 class="elementor-heading-title elementor-size-default">What would you like <em>to find this season?</em></h2>				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-2e567387 e-con-full e-flex e-con e-child" data-id="2e567387" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-6d74edeb elementor-widget elementor-widget-text-editor" data-id="6d74edeb" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									A member of the team calls you within one working day. There is no charge, and nobody else sees your details.								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-70d697ec e-con-full e-flex e-con e-child" data-id="70d697ec" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-79415800 e-con-full e-flex e-con e-child" data-id="79415800" data-element_type="container" data-e-type="container">
		<div class="elementor-element elementor-element-749f1b49 e-con-full e-flex e-con e-child" data-id="749f1b49" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-4a23f988 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="4a23f988" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-4bd5f089 e-con-full e-flex e-con e-child" data-id="4bd5f089" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-50ce85b0 elementor-widget elementor-widget-heading" data-id="50ce85b0" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Office Address</p>				</div>
				</div>
				<div class="elementor-element elementor-element-505b60c1 elementor-widget elementor-widget-text-editor" data-id="505b60c1" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									KSHETRAM REALTY LLP<br>Office No. __, Building Name, Street / Road<br>Locality, Mumbai, Maharashtra 4000XX								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-6905dc15 e-con-full e-flex e-con e-child" data-id="6905dc15" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-21ba780b elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="21ba780b" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-alt" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-7ee20bc1 e-con-full e-flex e-con e-child" data-id="7ee20bc1" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-2c60bd77 elementor-widget elementor-widget-heading" data-id="2c60bd77" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Call Us</p>				</div>
				</div>
				<div class="elementor-element elementor-element-643516eb elementor-widget elementor-widget-text-editor" data-id="643516eb" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="tel:+910000000000" style="color:#462D05">+91 00000 00000</a>  ·  <a href="tel:+910000000001" style="color:#462D05">+91 00000 00001</a>								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-53bcb7b6 e-con-full e-flex e-con e-child" data-id="53bcb7b6" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-68bfcbb2 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="68bfcbb2" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fab-whatsapp" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-325e167b e-con-full e-flex e-con e-child" data-id="325e167b" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-1b17fc7e elementor-widget elementor-widget-heading" data-id="1b17fc7e" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">WhatsApp</p>				</div>
				</div>
				<div class="elementor-element elementor-element-b091541 elementor-widget elementor-widget-text-editor" data-id="b091541" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="https://wa.me/910000000000?text=Hello%2C%20I%20am%20interested%20in%20a%20project%20listed%20on%20KSHETRAM%20REALTY.%20Kindly%20share%20further%20details." style="color:#462D05">Chat with us on WhatsApp</a>								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-138fe8f2 e-con-full e-flex e-con e-child" data-id="138fe8f2" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-77d4cc2b elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="77d4cc2b" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-envelope" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-2bbb5418 e-con-full e-flex e-con e-child" data-id="2bbb5418" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-175197b4 elementor-widget elementor-widget-heading" data-id="175197b4" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Email</p>				</div>
				</div>
				<div class="elementor-element elementor-element-72dc77dc elementor-widget elementor-widget-text-editor" data-id="72dc77dc" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<a href="mailto:hello@kshetram.in" style="color:#462D05">hello@kshetram.in</a>								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-71f450e7 e-con-full e-flex e-con e-child" data-id="71f450e7" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-1fc1f9f4 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="1fc1f9f4" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-far-clock" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm0 448c-110.5 0-200-89.5-200-200S145.5 56 256 56s200 89.5 200 200-89.5 200-200 200zm61.8-104.4l-84.9-61.7c-3.1-2.3-4.9-5.9-4.9-9.7V116c0-6.6 5.4-12 12-12h32c6.6 0 12 5.4 12 12v141.7l66.8 48.6c5.4 3.9 6.5 11.4 2.6 16.8L334.6 349c-3.9 5.3-11.4 6.5-16.8 2.6z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-31e1d651 e-con-full e-flex e-con e-child" data-id="31e1d651" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-42c35b65 elementor-widget elementor-widget-heading" data-id="42c35b65" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Working Hours</p>				</div>
				</div>
				<div class="elementor-element elementor-element-14033e2f elementor-widget elementor-widget-text-editor" data-id="14033e2f" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									Monday to Saturday: 10:00 AM – 7:00 PM<br>Sunday: By appointment only								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-37d939ac e-con-full e-flex e-con e-child" data-id="37d939ac" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-4815e5d5 elementor-widget__width-initial elementor-view-default elementor-widget elementor-widget-icon" data-id="4815e5d5" data-element_type="widget" data-e-type="widget" data-widget_type="icon.default">
				<div class="elementor-widget-container">
							<div class="elementor-icon-wrapper">
			<div class="elementor-icon">
			<svg aria-hidden="true" class="e-font-icon-svg e-fas-certificate" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M458.622 255.92l45.985-45.005c13.708-12.977 7.316-36.039-10.664-40.339l-62.65-15.99 17.661-62.015c4.991-17.838-11.829-34.663-29.661-29.671l-61.994 17.667-15.984-62.671C337.085.197 313.765-6.276 300.99 7.228L256 53.57 211.011 7.229c-12.63-13.351-36.047-7.234-40.325 10.668l-15.984 62.671-61.995-17.667C74.87 57.907 58.056 74.738 63.046 92.572l17.661 62.015-62.65 15.99C.069 174.878-6.31 197.944 7.392 210.915l45.985 45.005-45.985 45.004c-13.708 12.977-7.316 36.039 10.664 40.339l62.65 15.99-17.661 62.015c-4.991 17.838 11.829 34.663 29.661 29.671l61.994-17.667 15.984 62.671c4.439 18.575 27.696 24.018 40.325 10.668L256 458.61l44.989 46.001c12.5 13.488 35.987 7.486 40.325-10.668l15.984-62.671 61.994 17.667c17.836 4.994 34.651-11.837 29.661-29.671l-17.661-62.015 62.65-15.99c17.987-4.302 24.366-27.367 10.664-40.339l-45.984-45.004z"></path></svg>			</div>
		</div>
						</div>
				</div>
		<div class="elementor-element elementor-element-70befc14 e-con-full e-flex e-con e-child" data-id="70befc14" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-1b94fd80 elementor-widget elementor-widget-heading" data-id="1b94fd80" data-element_type="widget" data-e-type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<p class="elementor-heading-title elementor-size-default">Registrations</p>				</div>
				</div>
				<div class="elementor-element elementor-element-458d2377 elementor-widget elementor-widget-text-editor" data-id="458d2377" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									MahaRERA No.: ____________  ·  GST No.: ____________								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-620d822 e-con-full e-flex e-con e-child" data-id="620d822" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-67719cc9 animated-slow elementor-invisible elementor-widget elementor-widget-button" data-id="67719cc9" data-element_type="widget" data-e-type="widget" data-settings="{&quot;_animation&quot;:&quot;fadeInUp&quot;}" data-widget_type="button.default">
				<div class="elementor-widget-container">
									<div class="elementor-button-wrapper">
					<a class="elementor-button elementor-button-link elementor-size-sm" href="https://maps.google.com/">
						<span class="elementor-button-content-wrapper">
									<span class="elementor-button-text">View on Google Maps</span>
					</span>
					</a>
				</div>
								</div>
				</div>
				</div>
				</div>
		<div class="elementor-element elementor-element-678137bc e-con-full e-flex e-con e-child" data-id="678137bc" data-element_type="container" data-e-type="container">
				<div class="elementor-element elementor-element-7011acbe elementor-button-align-stretch elementor-widget elementor-widget-form" data-id="7011acbe" data-element_type="widget" data-e-type="widget" data-settings="{&quot;step_next_label&quot;:&quot;Next&quot;,&quot;step_previous_label&quot;:&quot;Previous&quot;,&quot;button_width&quot;:&quot;100&quot;,&quot;step_type&quot;:&quot;number_text&quot;,&quot;step_icon_shape&quot;:&quot;circle&quot;}" data-widget_type="form.default">
				<div class="elementor-widget-container">
							<form class="elementor-form" method="post" action="<?= route('call-requests.store') ?>" name="Request a Call" aria-label="Request a Call">
<?php if ($kr_sent): ?><p class="kr-alert kr-ok" role="status">Thank you — we have received your request and will call you within one working day.</p><?php endif; ?>
<?php if ($kr_errors): ?><p class="kr-alert kr-err" role="alert"><?= implode('<br>', array_map('kr_e', $kr_errors)) ?></p><?php endif; ?>
<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
			<input type="hidden" name="post_id" value="606">
			<input type="hidden" name="form_id" value="7011acbe">
			<input type="hidden" name="referer_title" value="">

							<input type="hidden" name="queried_id" value="606">
			
			<div class="elementor-form-fields-wrapper elementor-labels-above">
								<div class="elementor-field-type-text elementor-field-group elementor-column elementor-field-group-name elementor-col-100 elementor-field-required">
												<label for="form-field-name" class="elementor-field-label">
								Full name *							</label>
														<input size="1" type="text" name="form_fields[name]" id="form-field-name" class="elementor-field elementor-size-sm  elementor-field-textual" placeholder="First and last" required="required">
											</div>
								<div class="elementor-field-type-tel elementor-field-group elementor-column elementor-field-group-mobile elementor-col-50 elementor-field-required">
												<label for="form-field-mobile" class="elementor-field-label">
								Mobile number *							</label>
								<input size="1" type="tel" name="form_fields[mobile]" id="form-field-mobile" class="elementor-field elementor-size-sm  elementor-field-textual" placeholder="+91" required="required" pattern="[0-9()#&amp;+*-=.]+" title="Only numbers and phone characters (#, -, *, etc) are accepted.">

						</div>
								<div class="elementor-field-type-email elementor-field-group elementor-column elementor-field-group-email elementor-col-50">
												<label for="form-field-email" class="elementor-field-label">
								Email address							</label>
														<input size="1" type="email" name="form_fields[email]" id="form-field-email" class="elementor-field elementor-size-sm  elementor-field-textual" placeholder="you@example.com">
											</div>
								<div class="elementor-field-type-select elementor-field-group elementor-column elementor-field-group-interest elementor-col-50 elementor-field-required">
												<label for="form-field-interest" class="elementor-field-label">
								Interested in *							</label>
								<div class="elementor-field elementor-select-wrapper remove-before ">
			<div class="select-caret-down-wrapper">
				<svg aria-hidden="true" class="e-font-icon-svg e-eicon-caret-down" viewbox="0 0 571.4 571.4" xmlns="http://www.w3.org/2000/svg"><path d="M571 393Q571 407 561 418L311 668Q300 679 286 679T261 668L11 418Q0 407 0 393T11 368 36 357H536Q550 357 561 368T571 393Z"></path></svg>			</div>
			<select name="form_fields[interest]" id="form-field-interest" class="elementor-field-textual elementor-size-sm" required="required">
									<option value="Property">Property</option>
									<option value="Project">Project</option>
									<option value="Channel Partnership">Channel Partnership</option>
									<option value="Services">Services</option>
									<option value="Package">Package</option>
									<option value="General">General</option>
							</select>
		</div>
						</div>
								<div class="elementor-field-type-select elementor-field-group elementor-column elementor-field-group-time elementor-col-50">
												<label for="form-field-time" class="elementor-field-label">
								Preferred contact time							</label>
								<div class="elementor-field elementor-select-wrapper remove-before ">
			<div class="select-caret-down-wrapper">
				<svg aria-hidden="true" class="e-font-icon-svg e-eicon-caret-down" viewbox="0 0 571.4 571.4" xmlns="http://www.w3.org/2000/svg"><path d="M571 393Q571 407 561 418L311 668Q300 679 286 679T261 668L11 418Q0 407 0 393T11 368 36 357H536Q550 357 561 368T571 393Z"></path></svg>			</div>
			<select name="form_fields[time]" id="form-field-time" class="elementor-field-textual elementor-size-sm">
									<option value="Morning">Morning</option>
									<option value="Afternoon">Afternoon</option>
									<option value="Evening">Evening</option>
							</select>
		</div>
						</div>
								<div class="elementor-field-type-textarea elementor-field-group elementor-column elementor-field-group-message elementor-col-100">
												<label for="form-field-message" class="elementor-field-label">
								Message							</label>
						<textarea class="elementor-field-textual elementor-field  elementor-size-sm" name="form_fields[message]" id="form-field-message" rows="4" placeholder="How can we help?"></textarea>				</div>
								<div class="elementor-field-type-acceptance elementor-field-group elementor-column elementor-field-group-consent elementor-col-100 elementor-field-required">
							<div class="elementor-field-subgroup">
			<span class="elementor-field-option">
				<input type="checkbox" name="form_fields[consent]" id="form-field-consent" class="elementor-field elementor-size-sm  elementor-acceptance-field" required="required">
				<label for="form-field-consent">I agree to the Privacy Policy and consent to be contacted.</label>			</span>
		</div>
						</div>
								<div class="elementor-field-group elementor-column elementor-field-type-submit elementor-col-100 e-form__buttons">
					<button class="elementor-button elementor-size-md" type="submit">
						<span class="elementor-button-content-wrapper">
																						<span class="elementor-button-text">Request a call</span>
													</span>
					</button>
				</div>
			</div>
		</form>
						</div>
				</div>
				<div class="elementor-element elementor-element-3cc8c2eb elementor-widget elementor-widget-text-editor" data-id="3cc8c2eb" data-element_type="widget" data-e-type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									A member of the team replies within one working day.								</div>
				</div>
				</div>
				</div>
					</div>
				</div>
				</div>
		
	
	
</div><!-- .entry-content .clear -->

	
	
</article><!-- #post-## -->

			</main><!-- #main -->
			
		
	</div><!-- #primary -->


	</div> <!-- ast-container -->
	</div><!-- #content -->
		<style>
/* ---- Our Services: designed grid (colours/fonts are read from the page itself) ---- */
.kr-svc-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:22px;width:100%;margin-top:10px}
.kr-svc{position:relative;display:flex;flex-direction:column;gap:14px;padding:34px 30px 28px;text-decoration:none;color:var(--kr-hc,inherit);border:1px solid var(--kr-line,rgba(70,45,5,.22));background:transparent;overflow:hidden;transition:transform .5s cubic-bezier(.22,.7,.2,1)}
.kr-svc:hover{transform:translateY(-6px)}
.kr-svc,.kr-svc:hover,.kr-svc:focus,.kr-svc:visited{color:var(--kr-hc,inherit);text-decoration:none}
.kr-svc:hover h3,.kr-svc:hover p,.kr-svc:hover .kr-svc-no,.kr-svc:hover .kr-svc-more{color:inherit}
.kr-svc-no,.kr-svc-more{color:var(--kr-acc,#462D05)}
.kr-svc:hover .kr-svc-no,.kr-svc:hover .kr-svc-more{color:var(--kr-acc,#462D05)}
.kr-svc-top{display:flex;align-items:center;justify-content:space-between}
.kr-svc-no{font-family:var(--kr-hf,inherit);font-style:italic;font-size:46px;line-height:1;color:var(--kr-acc,#462D05)}
.kr-svc svg{width:34px;height:34px;fill:none;stroke:var(--kr-acc,#462D05);stroke-width:1.3;stroke-linecap:round;stroke-linejoin:round;opacity:.9}
.kr-svc h3{margin:18px 0 0;font-family:var(--kr-hf,inherit);font-size:27px;font-weight:500;line-height:1.15;color:inherit}
.kr-svc p{margin:0;font-size:15.5px;line-height:1.65;opacity:.75;flex:1}
.kr-svc-more{display:inline-flex;gap:10px;align-items:center;margin-top:12px;padding-top:18px;border-top:1px solid var(--kr-line,rgba(70,45,5,.22));font-size:12.5px;letter-spacing:.18em;text-transform:uppercase;color:var(--kr-acc,#462D05)}
.kr-svc-more i{font-style:normal;font-size:18px;transition:transform .4s}
.kr-svc:hover .kr-svc-more i{transform:translateX(8px)}
/* ---- What We Offer ---- */
.kr-offer{background:var(--kr-bg,transparent);color:var(--kr-text,inherit);padding:20px 0 100px}
.kr-offer-in{max-width:1350px;margin:0 auto;padding:0 28px}
.kr-eb{display:inline-flex;align-items:center;gap:14px;font-size:12.5px;letter-spacing:.26em;text-transform:uppercase;color:var(--kr-acc,#462D05)}
.kr-eb::before{content:"";width:44px;height:1px;background:currentColor}
.kr-offer h2{margin:16px 0 0;font-family:var(--kr-hf,inherit);font-weight:500;font-size:clamp(32px,4vw,52px);line-height:1.1;color:var(--kr-hc,#462D05)}
.kr-offer h2 em{font-style:italic}
.kr-offer-grid{display:grid;grid-template-columns:repeat(4,1fr);margin-top:44px;border-top:1px solid var(--kr-line,rgba(70,45,5,.22));border-bottom:1px solid var(--kr-line,rgba(70,45,5,.22))}
.kr-offer-item{padding:36px 28px;border-right:1px solid var(--kr-line,rgba(70,45,5,.22))}
.kr-offer-item:last-child{border-right:0}
.kr-offer-item svg{width:36px;height:36px;fill:none;stroke:var(--kr-acc,#462D05);stroke-width:1.2;stroke-linecap:round;stroke-linejoin:round;margin-bottom:20px}
.kr-offer-item h3{margin:0;font-family:var(--kr-hf,inherit);font-size:24px;font-weight:500;color:var(--kr-hc,#462D05);line-height:1.2}
.kr-offer-item p{margin:10px 0 0;font-size:15.5px;opacity:.78}
@media(max-width:1000px){.kr-offer-grid{grid-template-columns:repeat(2,1fr)}.kr-offer-item:nth-child(2){border-right:0}.kr-offer-item:nth-child(-n+2){border-bottom:1px solid var(--kr-line,rgba(70,45,5,.22))}}
@media(max-width:600px){.kr-offer-grid{grid-template-columns:1fr}.kr-offer-item{border-right:0;border-bottom:1px solid var(--kr-line,rgba(70,45,5,.22))}.kr-offer-item:last-child{border-bottom:0}.kr-offer{padding-bottom:70px}}

/* ---- Packages (same design as packages.php) ---- */
.kr-pk-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:30px;align-items:center;width:100%}
.kr-pk{background:#fff;border:1px solid rgba(70,45,5,.14);padding:46px 44px 42px;color:var(--kr-text,#3b3226);display:flex;flex-direction:column}
.kr-pk.is-f{background:#462D05;border-color:#462D05;color:#fff;padding-top:52px;padding-bottom:48px;transform:translateY(-8px);box-shadow:0 34px 50px -28px rgba(70,45,5,.55)}
.kr-pk small{display:block;font-size:12px;letter-spacing:.24em;text-transform:uppercase;font-weight:500;opacity:.85}
.kr-pk-code{font-size:12px;letter-spacing:.26em;text-transform:uppercase;color:var(--kr-acc,#462D05)}
.kr-pk.is-f .kr-pk-code{color:var(--kr-gold,#DEA52A)}
.kr-pk h3{margin:18px 0 0;font-family:var(--kr-hf,inherit);font-size:52px;font-weight:500;line-height:1;letter-spacing:-.02em;color:var(--kr-hc,#462D05)}
.kr-pk.is-f h3{color:#fff}
.kr-pk-desc{margin:22px 0 0;font-size:18px;line-height:1.7;opacity:.9}
.kr-pk-row{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:34px;padding:34px 0;border-top:1px solid rgba(70,45,5,.18);border-bottom:1px solid rgba(70,45,5,.18)}
.kr-pk.is-f .kr-pk-row{border-color:rgba(255,255,255,.2)}
.kr-pk-row strong{display:block;margin-top:10px;font-family:var(--kr-hf,inherit);font-size:44px;font-weight:500;line-height:1;letter-spacing:-.02em;color:var(--kr-hc,#462D05)}
.kr-pk.is-f .kr-pk-row strong{color:#fff}
.kr-pk-row div:last-child strong{font-size:34px}
.kr-pk-dl{padding-top:26px}
.kr-pk-dl ul{list-style:none;margin:14px 0 0;padding:0}
.kr-pk-dl li{display:flex;align-items:center;gap:16px;padding:14px 0;border-bottom:1px solid rgba(70,45,5,.14)}
.kr-pk-dl li:last-child{border-bottom:0}
.kr-pk.is-f .kr-pk-dl li{border-color:rgba(255,255,255,.14)}
.kr-pk-dl svg{width:20px;height:20px;flex:0 0 20px;fill:none;stroke:var(--kr-gold,#DEA52A);stroke-width:1.5;stroke-linejoin:round}
.kr-pk-dl a,.kr-pk-dl a:hover,.kr-pk-dl a:focus,.kr-pk-dl a:visited{color:inherit;text-decoration:underline;text-underline-offset:3px;font-size:17px}
.kr-pk-acts{display:flex;gap:12px;flex-wrap:wrap;margin-top:34px}
/* buttons: colours are identical in every state (no hover colour change) */
.kr-b,.kr-b:hover,.kr-b:focus,.kr-b:active,.kr-b:visited{display:inline-flex;align-items:center;justify-content:center;padding:21px 34px;font:600 13px/1 var(--kr-bf,inherit);letter-spacing:.2em;text-transform:uppercase;text-decoration:none;cursor:pointer;border-radius:0;box-shadow:none;transition:transform .35s}
.kr-b:hover{transform:translateY(-2px)}
.kr-b-fill,.kr-b-fill:hover,.kr-b-fill:focus,.kr-b-fill:active,.kr-b-fill:visited{background:var(--kr-gold,#DEA52A);color:#462D05;border:1px solid var(--kr-gold,#DEA52A)}
.kr-b-line,.kr-b-line:hover,.kr-b-line:focus,.kr-b-line:active,.kr-b-line:visited{background:transparent;color:#1c1306;border:1px solid #1c1306}
.kr-pk.is-f .kr-b-line,.kr-pk.is-f .kr-b-line:hover,.kr-pk.is-f .kr-b-line:focus{color:#fff;border-color:#fff}
@media(max-width:1100px){.kr-pk-grid{grid-template-columns:1fr;max-width:620px;margin:0 auto}.kr-pk.is-f{transform:none}}
@media(max-width:560px){.kr-pk{padding:34px 24px}.kr-pk h3{font-size:42px}.kr-pk-row strong{font-size:36px}.kr-b{padding:18px 22px;width:100%}}
/* ---- Partners: load more ---- */
.kr-hide{display:none!important}
.kr-pop{animation:krIn .6s ease both}
.kr-more-wrap{width:100%;text-align:center;margin-top:34px}
.kr-more-wrap .kr-b{padding:18px 44px}
/* ---- Channel Partners: 3 columns, package-card design ---- */
#partners .elementor-element-5d276a1{
  display:grid!important;
  grid-template-columns:repeat(3,minmax(0,1fr));
  gap:30px;width:100%;
}
#partners .elementor-element-5d276a1>.e-con{
  --width:100%;width:100%!important;max-width:100%;
  min-height:200px;
  display:flex;align-items:center;justify-content:center;
  background:#fff!important;
  border:1px solid rgba(70,45,5,.14);
  padding:46px 44px;
  cursor:pointer;
  transition:transform .35s,box-shadow .35s,border-color .3s;
}
#partners .elementor-element-5d276a1>.e-con:hover{
  transform:translateY(-6px);
  box-shadow:0 34px 50px -28px rgba(70,45,5,.45);
}
#partners .elementor-element-5d276a1>.e-con.kr-on{
  border-color:#462D05;
  box-shadow:0 34px 50px -28px rgba(70,45,5,.55);
}
#partners .elementor-element-5d276a1 img{width:100%;max-width:280px;height:auto;margin:0 auto;display:block}
@media(max-width:1000px){
  #partners .elementor-element-5d276a1{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:560px){
  #partners .elementor-element-5d276a1{grid-template-columns:1fr}
  #partners .elementor-element-5d276a1>.e-con{padding:34px 24px;min-height:160px}
}
#kr-panels{width:100%;margin-top:34px;text-align:left}
.kr-hint{text-align:center;font-size:13px;letter-spacing:.18em;text-transform:uppercase;opacity:.7;margin-top:22px}
.kr-panel{display:none;background:var(--kr-bg,#fff);border:1px solid var(--kr-acc,#462D05);padding:40px;color:var(--kr-text,inherit)}
.kr-panel.open{display:block;animation:krIn .6s ease both}
@keyframes krIn{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:none}}
.kr-ph-head{display:flex;justify-content:space-between;align-items:center;gap:24px;flex-wrap:wrap;padding-bottom:26px;margin-bottom:30px;border-bottom:1px solid rgba(70,45,5,.18)}
.kr-panel h3,.kr-panel h4,.kr-dlg h3,.kr-dlg h4{font-family:var(--kr-hf,inherit);color:var(--kr-hc,#462D05);margin:0;line-height:1.1;font-weight:500}
.kr-panel h3{font-size:34px}.kr-panel h4{font-size:28px}
.kr-panel p,.kr-dlg p{margin:0}
.kr-sub{opacity:.75;margin-top:6px!important}
.kr-plink,.kr-plink:hover,.kr-plink:focus{color:var(--kr-acc,#462D05)}
.kr-plink{border-bottom:1px solid currentColor;padding-bottom:4px;font-size:13px;letter-spacing:.14em;text-transform:uppercase;text-decoration:none}
.kr-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:26px}
.kr-card{border:1px solid rgba(70,45,5,.18);background:#fff;display:flex;flex-direction:column}
.kr-media{position:relative;aspect-ratio:16/10;background:rgba(70,45,5,.08);overflow:hidden}
.kr-media img{width:100%;height:100%;object-fit:cover;display:block}
.kr-nophoto{display:grid;place-items:center;height:100%;color:rgba(70,45,5,.35);font-size:12px;letter-spacing:.2em;text-transform:uppercase}
.kr-tag{position:absolute;left:14px;top:14px;background:#462D05;color:#fff;font-size:11px;letter-spacing:.18em;text-transform:uppercase;padding:6px 12px}
.kr-thumbs{display:flex;gap:6px;padding:8px;background:rgba(70,45,5,.05)}
.kr-thumbs button{flex:0 0 72px;aspect-ratio:4/3;padding:0;border:2px solid transparent;background:none;cursor:pointer;opacity:.65}
.kr-thumbs button.on{border-color:#462D05;opacity:1}.kr-thumbs img{width:100%;height:100%;object-fit:cover;display:block}
.kr-body{padding:26px;display:flex;flex-direction:column;gap:12px;flex:1}
.kr-loc{font-size:12.5px;letter-spacing:.18em;text-transform:uppercase;color:var(--kr-acc,#462D05)}
.kr-chips{display:flex;gap:8px;flex-wrap:wrap}.kr-chips span{font-size:13px;padding:5px 12px;background:rgba(70,45,5,.08)}
.kr-acts{display:flex;gap:10px;flex-wrap:wrap;margin-top:auto;padding-top:8px}
.kr-acts .elementor-button{padding:12px 18px;font-size:12px;cursor:pointer}
.kr-empty{padding:30px;text-align:center;opacity:.7}
/* modal */
.kr-modal{position:fixed;inset:0;z-index:99999;display:none;align-items:center;justify-content:center;padding:22px;background:rgba(20,12,3,.72)}
.kr-modal.open{display:flex}
.kr-dlg{position:relative;width:100%;max-width:1060px;max-height:92vh;overflow:auto;background:var(--kr-bg,#fff);color:var(--kr-text,inherit);animation:krIn .5s ease both}
.kr-x{position:absolute;right:14px;top:14px;z-index:3;width:42px;height:42px;border:0;background:#462D05;color:#fff;font-size:22px;cursor:pointer}
.kr-dg{display:grid;grid-template-columns:1.1fr .9fr}
.kr-db{padding:44px 40px;display:flex;flex-direction:column;gap:14px}
.kr-db h3{font-size:40px}
.kr-facts{display:grid;grid-template-columns:1fr 1fr;border-top:1px solid rgba(70,45,5,.18)}
.kr-facts div{padding:12px 0;border-bottom:1px solid rgba(70,45,5,.18);font-size:15px}
.kr-facts b{display:block;font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:var(--kr-acc,#462D05);font-weight:500}
.kr-am{display:flex;flex-wrap:wrap;gap:8px}.kr-am span{padding:6px 13px;background:rgba(70,45,5,.08);font-size:14px}
body.kr-lock{overflow:hidden}
.kr-alert{padding:14px 18px;margin:0 0 18px;font-size:15px}
.kr-ok{background:#eef6ea;border-left:3px solid #5a8f45;color:#2f4f22}.kr-err{background:#fbeeee;border-left:3px solid #b64a4a;color:#6a2323}
@media(max-width:900px){.kr-dg{grid-template-columns:1fr}.kr-db{padding:28px 22px}}
@media(max-width:640px){.kr-panel{padding:22px 16px}.kr-grid{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){.kr-panel.open,.kr-dlg{animation:none}}
</style>

<!-- Featured-project panels (moved under the partner logo grid by JS) -->
<div id="kr-panels" hidden>
  <span id="partner-projects"></span>
  <p class="kr-hint" id="kr-hint">Click a partner to view featured projects</p>
  <?php foreach ($P as $p): ?>
  <div class="kr-panel" id="kr-panel-<?= kr_e($p['slug']) ?>" data-partner="<?= kr_e($p['slug']) ?>">
    <div class="kr-ph-head">
      <div><span class="kr-loc">Featured projects</span><h3 style="margin-top:8px"><?= kr_e($p['name']) ?></h3><p class="kr-sub"><?= kr_e($p['tagline']) ?></p></div>
      <a class="kr-plink" href="<?= url('builders/' . $p['slug']) ?>">Partner profile &amp; all projects →</a>
    </div>
    <?php if (!$p['projects']): ?><p class="kr-empty">Featured projects will appear here soon.</p><?php else: ?>
    <div class="kr-grid">
      <?php foreach ($p['projects'] as $pr): ?>
      <article class="kr-card">
        <div class="kr-media">
          <?php if ($pr['photos']): ?><img src="<?= kr_e(kr_asset($pr['photos'][0])) ?>" alt="<?= kr_e($pr['name']) ?>" loading="lazy"><?php else: ?><div class="kr-nophoto">Photo coming soon</div><?php endif; ?>
          <span class="kr-tag"><?= kr_e($pr['status']) ?></span>
        </div>
        <?php if (count($pr['photos']) > 1): ?><div class="kr-thumbs"><?php foreach ($pr['photos'] as $k => $ph): ?><button type="button" class="<?= $k ? '' : 'on' ?>" data-full="<?= kr_e(kr_asset($ph)) ?>" aria-label="Photo <?= $k + 1 ?>"><img src="<?= kr_e(kr_asset($ph)) ?>" alt="" loading="lazy"></button><?php endforeach; ?></div><?php endif; ?>
        <div class="kr-body">
          <span class="kr-loc"><?= kr_e($pr['location']) ?></span>
          <h4><?= kr_e($pr['name']) ?></h4>
          <p><?= kr_e($pr['writeup']) ?></p>
          <div class="kr-chips"><span><?= kr_e($pr['config']) ?></span><span><?= kr_e($pr['price']) ?></span></div>
          <div class="kr-acts">
            <a class="elementor-button elementor-button-link elementor-size-sm" href="#" role="button" data-project="<?= kr_e($pr['slug']) ?>"><span class="elementor-button-content-wrapper"><span class="elementor-button-text">Learn More</span></span></a>
            <a class="elementor-button elementor-button-link elementor-size-sm" href="<?= kr_e($pr['wa']) ?>" target="_blank" rel="noopener"><span class="elementor-button-content-wrapper"><span class="elementor-button-text">Contact Me</span></span></a>
            <a class="elementor-button elementor-button-link elementor-size-sm" href="#request-a-call" data-rac data-interest="Project" data-msg="Project: <?= kr_e($pr['name']) ?>, <?= kr_e($pr['location']) ?>"><span class="elementor-button-content-wrapper"><span class="elementor-button-text">Request a Call</span></span></a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>

<!-- Learn More: complete project details -->
<div class="kr-modal" id="kr-modal" role="dialog" aria-modal="true" aria-labelledby="kr-m-name">
  <div class="kr-dlg">
    <button type="button" class="kr-x" id="kr-x" aria-label="Close">×</button>
    <div class="kr-dg">
      <div><div class="kr-media" id="kr-m-media" style="aspect-ratio:4/3.2"></div><div class="kr-thumbs" id="kr-m-thumbs" hidden></div></div>
      <div class="kr-db">
        <span class="kr-loc" id="kr-m-loc"></span><h3 id="kr-m-name"></h3><p id="kr-m-writeup"></p>
        <div class="kr-facts" id="kr-m-facts"></div><p id="kr-m-details"></p>
        <h4 style="font-size:22px">Amenities</h4><div class="kr-am" id="kr-m-am"></div>
        <div class="kr-acts">
          <a class="elementor-button elementor-button-link elementor-size-sm" id="kr-m-wa" target="_blank" rel="noopener"><span class="elementor-button-content-wrapper"><span class="elementor-button-text">Contact Me</span></span></a>
          <a class="elementor-button elementor-button-link elementor-size-sm" id="kr-m-rac" href="#request-a-call" data-rac data-interest="Project"><span class="elementor-button-content-wrapper"><span class="elementor-button-text">Request a Call</span></span></a>
          <a class="elementor-button elementor-button-link elementor-size-sm" id="kr-m-page"><span class="elementor-button-content-wrapper"><span class="elementor-button-text">Full project page</span></span></a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  var $=function(s,c){return(c||document).querySelector(s)},$$=function(s,c){return[].slice.call((c||document).querySelectorAll(s))};
  var DATA=<?= json_encode($kr_modal_data, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>;
  var esc=function(s){var d=document.createElement('div');d.textContent=s==null?'':s;return d.innerHTML};

  /* borrow the site's own colours / fonts so the panels match the existing design */
  var root=document.documentElement,cs=function(el,p){return el?getComputedStyle(el)[p]:''};
  var h2=$('#services h2'),eb=$('#about .elementor-element-2fc39eee p'),bt=$('#about .elementor-widget-text-editor .elementor-widget-container'),sec=$('#about');
  if(h2){root.style.setProperty('--kr-hf',cs(h2,'fontFamily'));root.style.setProperty('--kr-hc',cs(h2,'color'))}
  if(eb)root.style.setProperty('--kr-acc',cs(eb,'color'));
  if(h2){root.style.setProperty('--kr-line','color-mix(in srgb,'+cs(h2,'color')+' 22%,transparent)')}
  var gb=$('.elementor-button');if(gb&&cs(gb,'backgroundColor')!=='rgba(0, 0, 0, 0)')root.style.setProperty('--kr-gold',cs(gb,'backgroundColor'));
  if(bt)root.style.setProperty('--kr-text',cs(bt,'color'));
  if(sec&&cs(sec,'backgroundColor')!=='rgba(0, 0, 0, 0)')root.style.setProperty('--kr-bg',cs(sec,'backgroundColor'));

  /* Partner logos are normal links to dedicated builder profile pages. */

  /* thumbs inside cards */
  $$('.kr-card').forEach(function(card){$$('.kr-thumbs button',card).forEach(function(b){b.addEventListener('click',function(){
    var im=$('.kr-media img',card);if(im)im.src=b.dataset.full;$$('.kr-thumbs button',card).forEach(function(x){x.classList.remove('on')});b.classList.add('on')})})});

  /* Learn More modal */
  var M=$('#kr-modal'),NP='<div class="kr-nophoto">Photo coming soon</div>';
  function main(src){$('#kr-m-media').innerHTML=src?'<img src="'+esc(src)+'" alt="">':NP}
  function open(slug){var d=DATA[slug];if(!d)return;
    $('#kr-m-loc').textContent=d.location+' · '+d.partner;$('#kr-m-name').textContent=d.name;$('#kr-m-writeup').textContent=d.writeup;$('#kr-m-details').textContent=d.details||'';
    $('#kr-m-facts').innerHTML=[['Configuration',d.config],['Price',d.price],['Status',d.status],['RERA No.',d.rera]].map(function(f){return'<div><b>'+f[0]+'</b>'+esc(f[1])+'</div>'}).join('');
    $('#kr-m-am').innerHTML=(d.amenities||[]).map(function(a){return'<span>'+esc(a)+'</span>'}).join('');
    var t=$('#kr-m-thumbs');main(d.photos&&d.photos[0]);
    if(d.photos&&d.photos.length>1){t.hidden=false;t.innerHTML=d.photos.map(function(p,i){return'<button type="button" class="'+(i?'':'on')+'" data-full="'+esc(p)+'"><img src="'+esc(p)+'" alt=""></button>'}).join('');
      $$('button',t).forEach(function(b){b.onclick=function(){main(b.dataset.full);$$('button',t).forEach(function(x){x.classList.remove('on')});b.classList.add('on')}})}else{t.hidden=true;t.innerHTML=''}
    $('#kr-m-wa').href=d.wa;$('#kr-m-page').href=d.page;$('#kr-m-rac').dataset.msg='Project: '+d.name+', '+d.location;
    M.classList.add('open');document.body.classList.add('kr-lock');$('#kr-x').focus()}
  function close(){M.classList.remove('open');document.body.classList.remove('kr-lock')}
  $$('[data-project]').forEach(function(b){b.addEventListener('click',function(e){e.preventDefault();open(b.dataset.project)})});
  $('#kr-x').addEventListener('click',close);M.addEventListener('click',function(e){if(e.target===M)close()});
  document.addEventListener('keydown',function(e){if(e.key==='Escape')close()});

  /* Load More partners */
  var mb=$('#kr-more');
  if(mb){mb.addEventListener('click',function(){
    var step=parseInt(mb.dataset.step,10)||8,hid=$$('#partners .kr-pcard.kr-hide');
    hid.slice(0,step).forEach(function(c,i){c.classList.remove('kr-hide','elementor-invisible');c.style.visibility='visible';c.style.opacity='';c.classList.add('kr-pop');c.style.animationDelay=(i*70)+'ms'});
    if(hid.length<=step)mb.parentNode.style.display='none'})}

  /* Request-a-Call shortcuts prefill the form */
  document.addEventListener('click',function(e){var a=e.target.closest('[data-rac]');if(!a)return;
    var s=$('#form-field-interest'),m=$('#form-field-message');if(a.dataset.interest&&s)s.value=a.dataset.interest;if(a.dataset.msg&&m)m.value=a.dataset.msg;close()});
})();
</script>

<?php
?>
@include('frontend.partials.footer')
<?php
?>
@include('frontend.partials.scripts')
<?php
