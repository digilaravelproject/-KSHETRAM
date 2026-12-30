<?php
$u = 'assets/uploads/2026/11/';
$steps = [
    ['id' => 'HWW001', 'priority' => 1, 'status' => 'enabled',
     'heading' => 'Understood in person',
     'image' => $u . 'Warm-Architectural-Consultation-Office-1-1-1-1.png', 'w' => 1182, 'h' => 1330, 'sets' => ['267x300' => 267, '910x1024' => 910, '768x864' => 768],
     'content' => '<p>We begin with a conversation, to know what you are really looking for and why.</p>',
     'created_at' => '2026-11-19 10:00:00', 'updated_at' => '2026-11-19 10:00:00'],
    ['id' => 'HWW002', 'priority' => 2, 'status' => 'enabled',
     'heading' => 'Curated, never crowded',
     'image' => $u . 'Sunlit-Architects-Workspace-with-Blueprints-and-Model-1-1-1-1.png', 'w' => 1536, 'h' => 1024, 'sets' => ['300x200' => 300, '1024x683' => 1024, '768x512' => 768],
     'content' => '<p>A short list from our partner projects, matched to your needs, budget and timeline.</p>',
     'created_at' => '2026-11-19 10:00:00', 'updated_at' => '2026-11-19 10:00:00'],
    ['id' => 'HWW003', 'priority' => 3, 'status' => 'enabled',
     'heading' => 'Presented with clarity',
     'image' => $u . 'South-Mumbai-Residences-at-Dusk-1-1-1-1.png', 'w' => 1536, 'h' => 1024, 'sets' => ['300x200' => 300, '1024x683' => 1024, '768x512' => 768],
     'content' => '<p>Complete project details, galleries, configurations and RERA information, up front.</p>',
     'created_at' => '2026-11-19 10:00:00', 'updated_at' => '2026-11-19 10:00:00'],
    ['id' => 'HWW004', 'priority' => 4, 'status' => 'enabled',
     'heading' => 'Supported until the keys',
     'image' => $u . 'Sunset-Oceanfront-Luxury-Living-Room-1-1-1.png', 'w' => 1600, 'h' => 800, 'sets' => ['300x150' => 300, '1024x512' => 1024, '768x384' => 768, '1536x768' => 1536],
     'content' => '<p>One team handles visits, negotiation, paperwork and every follow-up after.</p>',
     'created_at' => '2026-11-19 10:00:00', 'updated_at' => '2026-11-19 10:00:00'],
];
/* only Enabled records, in Priority order */
$steps = array_values(array_filter($steps, function ($r) { return $r['status'] === 'enabled' && trim($r['heading']) !== ''; }));
usort($steps, function ($a, $b) { return $a['priority'] - $b['priority']; });

return $steps;
