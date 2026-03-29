<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    session_start();
    $output = $_SESSION['pi_output'] ?? null;
    if (!$output) { header('Location: search.php'); exit; }

    $business    = htmlspecialchars($output['business_name']     ?? '');
    $category    = htmlspecialchars($output['business_category'] ?? '');
    $market      = htmlspecialchars($output['city_state']        ?? '');
    $product     = htmlspecialchars($output['media_product']     ?? '');
    $int_type    = htmlspecialchars($output['interaction_type']  ?? '');
    $gen_at      = htmlspecialchars($output['generated_at']      ?? '');
    $dossier_raw = $output['dossier']      ?? '';
    $brief_raw   = $output['brief']        ?? '';
    $s1_err      = $output['stage1_error'] ?? null;
    $s2_err      = $output['stage2_error'] ?? null;
    $saved_id    = (int)($_SESSION['pi_saved_id'] ?? 0);
    ?>
    <title>PitchIntel — <?= $business ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
    :root {
        --ink:       #0d1117;
        --soft:      #374151;
        --muted:     #6b7280;
        --surface:   #fff;
        --ground:    #f3f4f7;
        --border:    #e5e7eb;
        --accent:    #c8972a;
        --acc-dim:   #fef9ed;
        --signal:    #1d4ed8;
        --sig-dim:   #eff6ff;
        --green:     #065f46;
        --green-dim: #ecfdf5;
        --green-bdr: #a7f3d0;
        --warn:      #92400e;
        --warn-dim:  #fffbeb;
        --warn-bdr:  #fcd34d;
        --purple:    #5b21b6;
        --purp-dim:  #f5f3ff;
        --red:       #991b1b;
        --red-dim:   #fef2f2;
    }
    html { font-size:15px; scroll-behavior:smooth; }
    body { min-height:100vh; background:var(--ground); color:var(--ink); font-family:'Inter',sans-serif; line-height:1.6; }

    /* ── HEADER ── */
    header { background:var(--ink); padding:0 1.75rem; height:52px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:300; }
    .logo { display:flex; align-items:center; gap:.4rem; text-decoration:none; }
    .logo-word { font-size:1rem; font-weight:700; color:#fff; letter-spacing:-.01em; }
    .logo-pip { width:5px; height:5px; background:var(--accent); border-radius:50%; }
    .hdr-r { display:flex; align-items:center; gap:.5rem; }
    .btn { display:inline-flex; align-items:center; gap:.3rem; padding:.35rem .8rem; border-radius:6px; font-family:'Inter',sans-serif; font-size:.75rem; font-weight:600; cursor:pointer; text-decoration:none; border:none; transition:all .15s; }
    .btn-ghost { background:rgba(255,255,255,.08); color:rgba(255,255,255,.6); }
    .btn-ghost:hover { background:rgba(255,255,255,.14); color:#fff; }
    .btn-gold { background:var(--accent); color:var(--ink); }
    .btn-gold:hover { background:#d9a72f; }
    .btn-save { background:rgba(255,255,255,.1); color:rgba(255,255,255,.75); border:1px solid rgba(255,255,255,.15); }
    .btn-save:hover { background:rgba(255,255,255,.16); color:#fff; }
    .btn-save.saved { background:rgba(6,95,70,.5); color:#6ee7b7; border-color:rgba(110,231,183,.3); }

    /* ── BIZ BAR ── */
    .biz-bar { background:var(--surface); border-bottom:1px solid var(--border); padding:.9rem 1.75rem; }
    .biz-bar-in { max-width:1240px; margin:0 auto; display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
    .biz-name { font-size:1.35rem; font-weight:800; letter-spacing:-.02em; line-height:1.2; color:var(--ink); }
    .chips { display:flex; flex-wrap:wrap; gap:.35rem; margin-top:.4rem; }
    .chip { font-size:.68rem; font-weight:500; color:var(--soft); background:var(--ground); border:1px solid var(--border); padding:.18rem .5rem; border-radius:20px; }
    .gen-time { font-size:.68rem; color:var(--muted); margin-top:.25rem; }

    /* ── TABS ── */
    .tabs-bar { background:var(--surface); border-bottom:2px solid var(--border); padding:0 1.75rem; position:sticky; top:52px; z-index:200; }
    .tabs-in { max-width:1240px; margin:0 auto; display:flex; }
    .tab { padding:.7rem 1.1rem; font-family:'Inter',sans-serif; font-size:.78rem; font-weight:600; color:var(--muted); background:none; border:none; border-bottom:2px solid transparent; margin-bottom:-2px; cursor:pointer; transition:all .15s; display:flex; align-items:center; gap:.35rem; }
    .tab:hover { color:var(--ink); }
    .tab.on { color:var(--ink); border-bottom-color:var(--accent); }
    .tab-n { background:var(--ground); color:var(--muted); font-size:.62rem; font-weight:700; padding:.08rem .38rem; border-radius:10px; }
    .tab.on .tab-n { background:var(--acc-dim); color:var(--warn); }

    /* ── LAYOUT ── */
    .area { max-width:1240px; margin:0 auto; padding:1.25rem 1.75rem 4rem; }
    .panel { display:none; }
    .panel.on { display:block; }
    .g2 { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
    .full { grid-column:1/-1; }

    /* ── SECTION CARDS ── */
    .card { background:var(--surface); border:1px solid var(--border); border-radius:10px; overflow:hidden; }
    .card-head { display:flex; align-items:center; gap:.5rem; padding:.6rem 1rem; border-bottom:1px solid var(--border); }
    .card-ico { width:24px; height:24px; border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:.8rem; flex-shrink:0; }
    .card-lbl { font-size:.65rem; font-weight:700; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); }
    .card-bd { padding:1rem; }

    /* ── OPENING LINE ── */
    .card-open .card-head { background:var(--ink); border-color:var(--ink); }
    .card-open .card-ico  { background:var(--accent); }
    .card-open .card-lbl  { color:rgba(255,255,255,.4); }
    .card-open .card-bd   { background:var(--ink); }
    .open-txt { font-size:1rem; font-style:italic; color:#fff; line-height:1.7; font-weight:400; }
    .open-txt::before { content:'"'; color:var(--accent); font-size:1.4rem; line-height:0; vertical-align:-.3em; margin-right:.2em; }
    .open-txt::after  { content:'"'; color:var(--accent); font-size:1.4rem; line-height:0; vertical-align:-.3em; margin-left:.2em; }
    .copy-btn { display:inline-flex; align-items:center; gap:.3rem; margin-top:.75rem; padding:.3rem .65rem; background:rgba(255,255,255,.09); border:1px solid rgba(255,255,255,.14); border-radius:5px; color:rgba(255,255,255,.55); font-size:.7rem; font-weight:600; cursor:pointer; transition:all .15s; font-family:'Inter',sans-serif; }
    .copy-btn:hover { background:rgba(255,255,255,.16); color:#fff; }
    .copy-btn.ok { background:rgba(200,151,42,.2); border-color:var(--accent); color:var(--accent); }

    /* ── PROSE SECTIONS (situation, opportunity, caution, ask) ── */
    .prose { font-size:.88rem; color:var(--soft); line-height:1.75; }
    .prose strong { color:var(--ink); font-weight:600; }

    /* ── LEAD / HOLD ── */
    .lead-g { display:grid; grid-template-columns:1fr 1fr; gap:.85rem; }
    .lead-hd { font-size:.63rem; font-weight:700; letter-spacing:.09em; text-transform:uppercase; margin-bottom:.5rem; padding-bottom:.35rem; border-bottom:2px solid; }
    .col-lead .lead-hd { color:#166534; border-color:#86efac; }
    .col-hold .lead-hd { color:var(--warn); border-color:var(--warn-bdr); }
    .lead-list { display:flex; flex-direction:column; gap:.35rem; }
    .lead-item { font-size:.84rem; color:var(--soft); line-height:1.55; padding:.4rem .6rem; border-radius:5px; border-left:2px solid; }
    .col-lead .lead-item { background:#f0fdf4; border-color:#86efac; }
    .col-hold .lead-item { background:var(--warn-dim); border-color:var(--warn-bdr); }

    /* ── TALKING POINTS ── */
    .pts { display:flex; flex-direction:column; gap:.45rem; }
    .pt { display:flex; gap:.7rem; align-items:flex-start; padding:.65rem .8rem; background:var(--ground); border-radius:7px; border:1px solid var(--border); }
    .pt-n { width:22px; height:22px; min-width:22px; background:var(--purple); color:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:.62rem; font-weight:700; margin-top:2px; }
    .pt-t { font-size:.86rem; color:var(--soft); line-height:1.6; flex:1; }
    .pt-t strong { color:var(--ink); }

    /* ── OBJECTIONS ── */
    .obj-note { font-size:.72rem; color:var(--muted); margin-bottom:.55rem; }
    .obj-list { display:flex; flex-direction:column; gap:.5rem; }
    .obj { border:1px solid var(--border); border-radius:7px; overflow:hidden; cursor:pointer; }
    .obj-q { display:flex; align-items:flex-start; gap:.5rem; padding:.6rem .85rem; background:var(--sig-dim); transition:background .15s; }
    .obj-q:hover, .obj.open .obj-q { background:#dbeafe; }
    .obj-q-txt { font-size:.83rem; font-weight:600; color:var(--signal); flex:1; line-height:1.5; }
    .obj-chev { font-size:.6rem; color:var(--muted); transition:transform .2s; margin-top:3px; flex-shrink:0; }
    .obj.open .obj-chev { transform:rotate(180deg); }
    .obj-a { padding:.7rem .85rem; background:var(--surface); border-top:1px solid var(--border); display:none; font-size:.84rem; color:var(--soft); line-height:1.65; }
    .obj.open .obj-a { display:block; }

    /* ── ASK BOX ── */
    .ask-box { background:var(--green-dim); border:1px solid var(--green-bdr); border-radius:8px; padding:.9rem 1rem; display:flex; gap:.7rem; align-items:flex-start; }
    .ask-ico { font-size:1rem; flex-shrink:0; margin-top:1px; }
    .ask-txt { font-size:.88rem; font-weight:500; color:var(--green); line-height:1.65; }
    .ask-txt strong { color:#064e3b; }

    /* ── CAUTION BOX ── */
    .caut-box { background:var(--warn-dim); border:1px solid var(--warn-bdr); border-radius:8px; padding:.9rem 1rem; display:flex; gap:.7rem; align-items:flex-start; }
    .caut-ico { font-size:1rem; flex-shrink:0; margin-top:1px; }
    .caut-txt { font-size:.88rem; color:var(--warn); line-height:1.65; }
    .caut-txt strong { color:#78350f; }

    /* ── TAKEAWAY ── */
    .takeaway { background:var(--ink); border-radius:10px; padding:1.1rem 1.4rem; display:flex; align-items:flex-start; gap:.9rem; margin-top:.25rem; }
    .take-pip { width:26px; height:26px; min-width:26px; background:var(--accent); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:.75rem; color:var(--ink); font-weight:700; }
    .take-txt { font-size:.93rem; font-style:italic; color:rgba(255,255,255,.9); line-height:1.7; font-weight:400; }

    /* ── DOSSIER FIELDS ── */
    .dos-card { background:var(--surface); border:1px solid var(--border); border-radius:10px; overflow:hidden; }
    .dos-head { display:flex; align-items:center; gap:.5rem; padding:.6rem 1rem; border-bottom:1px solid var(--border); background:var(--ground); }
    .dos-ico { font-size:.85rem; }
    .dos-ttl { font-size:.65rem; font-weight:700; letter-spacing:.09em; text-transform:uppercase; color:var(--muted); }
    .dos-bd  { padding:.1rem 0; }

    /* Each field row */
    .field-row { display:flex; gap:.75rem; align-items:flex-start; padding:.65rem 1rem; border-bottom:1px solid var(--border); }
    .field-row:last-child { border-bottom:none; }
    .field-label { font-size:.72rem; font-weight:700; color:var(--muted); min-width:140px; max-width:140px; padding-top:.1rem; line-height:1.4; flex-shrink:0; letter-spacing:-.01em; }
    .field-value { font-size:.86rem; color:var(--soft); line-height:1.6; flex:1; }
    .field-value strong { color:var(--ink); font-weight:600; }

    /* Fallback plain list for dossier sections without bold labels */
    .dos-plain { padding:.65rem 1rem; font-size:.86rem; color:var(--soft); line-height:1.65; }
    .dos-plain p { margin-bottom:.4rem; }
    .dos-plain p:last-child { margin-bottom:0; }

    /* ── BADGES ── */
    .b-nf  { display:inline-flex; align-items:center; font-size:.65rem; font-weight:700; padding:.08rem .4rem; border-radius:20px; background:#f9fafb; color:#9ca3af; border:1px solid var(--border); vertical-align:middle; }
    .b-cc  { display:inline; font-size:.68rem; font-weight:700; color:var(--purple); background:var(--purp-dim); border:1px solid #ddd6fe; padding:.04rem .35rem; border-radius:3px; }
    .b-lim { display:inline-flex; align-items:center; gap:.25rem; font-size:.68rem; font-weight:600; padding:.15rem .5rem; border-radius:5px; background:var(--warn-dim); color:var(--warn); border:1px solid var(--warn-bdr); }
    .b-lim a { color:var(--signal); text-decoration:underline; }

    /* ── ERRORS ── */
    .err { background:var(--red-dim); border:1px solid #fecaca; border-radius:8px; padding:.9rem 1.1rem; color:var(--red); font-size:.85rem; margin-bottom:1rem; }

    /* ── SAVE TOAST ── */
    #toast { position:fixed; bottom:1.5rem; right:1.5rem; background:var(--ink); color:#fff; font-size:.8rem; font-weight:500; padding:.6rem 1rem; border-radius:8px; display:none; z-index:999; box-shadow:0 4px 20px rgba(0,0,0,.25); }
    #toast.show { display:block; }

    @media print {
        header,.tabs-bar,.hdr-r,.copy-btn,#toast { display:none !important; }
        body { background:white; }
        .panel { display:block !important; }
        .g2 { grid-template-columns:1fr 1fr; }
        .lead-g { grid-template-columns:1fr 1fr; }
    }
    @media (max-width:860px) {
        .g2,.lead-g { grid-template-columns:1fr; }
        .full { grid-column:1; }
        .field-label { min-width:110px; max-width:110px; }
        .area,.biz-bar,.tabs-bar,header { padding-left:1rem; padding-right:1rem; }
    }
    </style>
</head>
<body>

<?php

// ═══════════════════════════════════════════════════════════
// PARSING HELPERS
// ═══════════════════════════════════════════════════════════

/**
 * Splits AI brief output into numbered sections.
 * Works regardless of whether the AI uses:
 *   "1. THE SITUATION" or "**1. The Situation**" or "1) Situation" etc.
 * Returns array keyed 1..8
 */
function parse_brief_sections(string $text): array {
    $sections = [];
    // Split on lines that start with a digit 1-9 followed by . or )
    // Works with "1." "2." "1)" "**1." etc.
    $parts = preg_split('/\n(?=\s*\*{0,2}\d+[\.\)]\s)/m', "\n".$text);
    foreach ($parts as $part) {
        $part = trim($part);
        if (!$part) continue;
        // Extract the section number from the start
        if (preg_match('/^\*{0,2}(\d+)[\.\)]\s/', $part, $m)) {
            $n = (int)$m[1];
            // Remove the header line
            $body = preg_replace('/^\*{0,2}\d+[\.\)][^\n]*\n?/', '', $part, 1);
            // Strip leading/trailing bold markers from the body
            $sections[$n] = trim($body);
        }
    }
    return $sections;
}

/**
 * Splits dossier text into named sections.
 * Finds ALL-CAPS headers like "BUSINESS FUNDAMENTALS"
 */
function parse_dossier_sections(string $text): array {
    $sections = [];
    // Split on lines that are ALL CAPS (the section headers)
    $parts = preg_split('/\n([A-Z][A-Z\s\/&]+)\n/', "\n".$text, -1, PREG_SPLIT_DELIM_CAPTURE);
    $key = 'general';
    foreach ($parts as $i => $part) {
        if ($i % 2 === 1) {
            // This is a captured header
            $key = trim($part);
        } else {
            $body = trim($part);
            if ($body && $key) {
                $sections[$key] = $body;
            }
        }
    }
    return $sections;
}

/**
 * Parses a dossier section into field rows.
 * Looks for "- **Label:** value" or "**Label:** value" patterns.
 * Returns array of ['label'=>string, 'value'=>string]
 * Falls back to plain bullet list if no bold labels found.
 */
function parse_dossier_fields(string $text): array {
    $fields = [];
    $lines = explode("\n", $text);
    $current_label = null;
    $current_value = '';

    foreach ($lines as $line) {
        $t = trim($line);
        if (!$t || $t === '---') continue;

        // Match "- **Label:** value" or "**Label:** value" or "- **Label**:" etc.
        if (preg_match('/^[-•]?\s*\*\*([^*:]+[^*]):?\*\*:?\s*(.*)/u', $t, $m)) {
            // Save previous
            if ($current_label !== null) {
                $fields[] = ['label' => $current_label, 'value' => trim($current_value)];
            }
            $current_label = trim($m[1], ':');
            $current_value = trim($m[2]);
        } elseif ($current_label !== null && $t && !preg_match('/^[-•]\s+\*\*/', $t)) {
            // Continuation of current value
            $current_value .= ' ' . $t;
        } elseif (preg_match('/^[-•]\s+(.+)/', $t, $m) && $current_label === null) {
            // Plain bullet — no bold label found, use as-is
            $fields[] = ['label' => null, 'value' => $m[1]];
        }
    }
    // Flush last
    if ($current_label !== null) {
        $fields[] = ['label' => $current_label, 'value' => trim($current_value)];
    }

    return $fields;
}

/**
 * Parses "Lead With / Hold Back" section
 */
function parse_lead_hold(string $text): array {
    $lead = []; $hold = []; $cur = 'lead';
    foreach (explode("\n", $text) as $line) {
        $t = trim($line);
        if (!$t) continue;
        if (stripos($t, 'lead with') !== false || stripos($t, 'lead:') !== false) { $cur = 'lead'; continue; }
        if (stripos($t, 'hold back') !== false || stripos($t, 'hold:') !== false) { $cur = 'hold'; continue; }
        // Remove bullet prefix
        $t = preg_replace('/^[-•\*]\s+/', '', $t);
        // Remove bold markers
        $t = preg_replace('/\*\*(.*?)\*\*/', '$1', $t);
        if ($t && strlen($t) > 5 && !preg_match('/^[A-Z\s:]+$/', $t)) {
            $$cur[] = $t;
        }
    }
    return [$lead, $hold];
}

/**
 * Parses objections section into Q/A pairs.
 * Handles **"question"** pattern and plain bullet pairs.
 */
function parse_objections(string $text): array {
    $pairs = [];
    // Strategy 1: bold questions
    $parts = preg_split('/\*\*([^*]{10,})\*\*/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    $q = null;
    foreach ($parts as $i => $p) {
        $p = trim($p);
        if (!$p) continue;
        if ($i % 2 === 1) {
            $q = trim($p, '"\'');
        } elseif ($q !== null && strlen($p) > 20) {
            $pairs[] = ['q' => $q, 'a' => $p];
            $q = null;
        }
    }
    if (!empty($pairs)) return $pairs;

    // Strategy 2: numbered or bulleted pairs
    $bullets = [];
    foreach (explode("\n", $text) as $line) {
        $t = trim($line);
        if (!$t) continue;
        $t = preg_replace('/^[\d\.\-\•\*]+\s+/', '', $t);
        if (strlen($t) > 8) $bullets[] = $t;
    }
    // Group into pairs (odd = objection, even = response)
    for ($i = 0; $i < count($bullets); $i += 2) {
        $pairs[] = ['q' => $bullets[$i], 'a' => $bullets[$i+1] ?? ''];
    }
    return $pairs;
}

/**
 * Extracts the final bold sentence as the takeaway
 */
function get_takeaway(string $text): string {
    preg_match_all('/\*\*(.*?)\*\*/s', $text, $m);
    foreach (array_reverse($m[1] ?? []) as $p)
        if (strlen(trim($p)) > 25) return trim($p);
    // Fallback: last non-empty paragraph
    $lines = array_filter(array_map('trim', explode("\n", $text)));
    return trim(end($lines) ?: '');
}

/**
 * Extracts opening line from section 2 text
 */
function get_opening_line(string $text): string {
    // Remove bullet/quote wrappers, take first real line
    $lines = array_filter(array_map('trim', explode("\n", $text)));
    foreach ($lines as $line) {
        $line = preg_replace('/^[-•"\'*\s]+/', '', $line);
        $line = trim($line, '"\'*');
        if (strlen($line) > 20) return $line;
    }
    return '';
}

/**
 * Applies inline formatting: **bold**, badges, plain HTML escape
 */
function fmt(string $s): string {
    $s = htmlspecialchars($s, ENT_QUOTES, 'UTF-8', false);
    $s = preg_replace('/\*\*(.*?)\*\*/s', '<strong>$1</strong>', $s);
    $s = str_replace('NOT FOUND', '<span class="b-nf">○ Not found</span>', $s);
    $s = str_replace('[CATEGORY CONTEXT]', '<span class="b-cc">Category context</span>', $s);
    $disc = htmlspecialchars('No active ads confirmed — verify directly at facebook.com/ads/library before drawing conclusions.');
    $s = str_replace(
        $disc,
        '<span class="b-lim">⚠ Unverified — <a href="https://www.facebook.com/ads/library" target="_blank" rel="noopener">Check Meta Ad Library →</a></span>',
        $s
    );
    return $s;
}

/**
 * Renders a dossier section as field rows or plain list
 */
function render_dossier_section(string $text): string {
    if (!trim($text)) return '<div class="dos-plain"><p style="color:var(--muted)">No data available.</p></div>';

    $fields = parse_dossier_fields($text);
    if (empty($fields)) {
        // Fallback: plain paragraphs
        $h = '<div class="dos-plain">';
        foreach (array_filter(array_map('trim', explode("\n", $text))) as $line) {
            $line = preg_replace('/^[-•]\s+/', '', $line);
            if ($line) $h .= '<p>'.fmt($line).'</p>';
        }
        return $h.'</div>';
    }

    // Check if we have real labeled fields
    $has_labels = !empty(array_filter($fields, fn($f) => $f['label'] !== null));

    if (!$has_labels) {
        // All plain bullets
        $h = '<div class="dos-plain">';
        foreach ($fields as $f) $h .= '<p>'.fmt($f['value']).'</p>';
        return $h.'</div>';
    }

    // Field rows
    $h = '';
    foreach ($fields as $f) {
        if ($f['label']) {
            $h .= '<div class="field-row"><div class="field-label">'.htmlspecialchars($f['label']).'</div><div class="field-value">'.fmt($f['value']).'</div></div>';
        } else {
            $h .= '<div class="field-row"><div class="field-label" style="color:var(--border)">—</div><div class="field-value">'.fmt($f['value']).'</div></div>';
        }
    }
    return $h;
}

// ═══════════════════════════════════════════════════════════
// PARSE THE OUTPUTS
// ═══════════════════════════════════════════════════════════
$brief_sections  = parse_brief_sections($brief_raw);
$dossier_sections = parse_dossier_sections($dossier_raw);

$s1  = $brief_sections[1] ?? '';
$s2  = $brief_sections[2] ?? '';
$s3  = $brief_sections[3] ?? '';
$s4  = $brief_sections[4] ?? '';
$s5  = $brief_sections[5] ?? '';
$s6  = $brief_sections[6] ?? '';
$s7  = $brief_sections[7] ?? '';
$s8  = $brief_sections[8] ?? '';

$opening_line = get_opening_line($s2);
$takeaway     = get_takeaway($brief_raw);
[$leads, $holds] = parse_lead_hold($s4);
$pts  = [];
foreach (explode("\n", $s5) as $line) {
    $t = preg_replace('/^[-•\d\.\*]+\s+/', '', trim($line));
    $t = preg_replace('/^\*\*(.*?)\*\*\s*/', '$1 — ', $t); // bold opener as prefix
    if (strlen($t) > 15) $pts[] = $t;
}
$objs = parse_objections($s6);

// Dossier section lookup — try common header variations
function ds(array $d, string ...$keys): string {
    foreach ($keys as $k) {
        foreach ($d as $dk => $dv) {
            if (stripos($dk, $k) !== false) return $dv;
        }
    }
    return '';
}
$d_fund = ds($dossier_sections, 'BUSINESS FUNDAMENTALS', 'FUNDAMENTALS');
$d_dig  = ds($dossier_sections, 'DIGITAL AND MARKETING', 'DIGITAL', 'MARKETING PRESENCE');
$d_rep  = ds($dossier_sections, 'REPUTATION');
$d_comp = ds($dossier_sections, 'COMPETITIVE');
$d_time = ds($dossier_sections, 'TIMING', 'URGENCY');
// Fallback: if dossier sections didn't parse, show the whole raw text in fundamentals
if (!$d_fund && !$d_dig && !$d_rep && !$d_comp && !$d_time) {
    $d_fund = $dossier_raw;
}
?>

<!-- ── HEADER ── -->
<header>
    <a class="logo" href="search.php">
        <span class="logo-word">PitchIntel</span>
        <span class="logo-pip"></span>
    </a>
    <div class="hdr-r">
        <a class="btn btn-ghost" href="saved_searches.php">Saved</a>
        <a class="btn btn-ghost" href="search.php">← New</a>
        <button class="btn btn-save" id="save-btn" onclick="saveSearch()">
            <?= $saved_id ? '✓ Saved' : '↓ Save' ?>
        </button>
        <button class="btn btn-gold" onclick="window.print()">Print</button>
    </div>
</header>

<!-- ── BIZ BAR ── -->
<div class="biz-bar">
    <div class="biz-bar-in">
        <div>
            <div class="biz-name"><?= $business ?></div>
            <div class="chips">
                <?php foreach (array_filter([$category, $market, ucwords($product), ucwords(strtok($int_type,' —'))]) as $c): ?>
                <span class="chip"><?= $c ?></span>
                <?php endforeach; ?>
            </div>
            <div class="gen-time">Generated <?= $gen_at ?></div>
        </div>
    </div>
</div>

<!-- ── TABS ── -->
<div class="tabs-bar">
    <div class="tabs-in">
        <button class="tab on" onclick="sw('brief',this)">
            Sales Brief <span class="tab-n">8</span>
        </button>
        <button class="tab" onclick="sw('dossier',this)">
            Research Dossier <span class="tab-n">5</span>
        </button>
    </div>
</div>

<div class="area">

<?php if ($s1_err): ?>
<div class="err">
    <strong>Research error:</strong> <?= htmlspecialchars($s1_err) ?>
    <a href="search.php" style="color:var(--signal);margin-left:.5rem;">← Try again</a>
</div>
<?php endif; ?>

<!-- ══════════════════════════════════════════════ -->
<!-- BRIEF TAB                                      -->
<!-- ══════════════════════════════════════════════ -->
<div class="panel on" id="panel-brief">

<?php if ($s2_err): ?>
<div class="err">
    <strong>Brief could not be generated:</strong> <?= htmlspecialchars($s2_err) ?>
    <div style="margin-top:.35rem;color:var(--muted);font-size:.82rem;">Research dossier is still available in the Dossier tab.</div>
</div>
<?php elseif (!$brief_raw): ?>
<div style="text-align:center;padding:3rem;color:var(--muted);">No brief generated. Check the Dossier tab for research data.</div>
<?php else: ?>

<div class="g2">

    <!-- OPENING LINE -->
    <?php if ($opening_line): ?>
    <div class="card card-open full">
        <div class="card-head">
            <div class="card-ico">💬</div>
            <span class="card-lbl">Your Opening Line</span>
        </div>
        <div class="card-bd">
            <div class="open-txt" id="ol"><?= htmlspecialchars($opening_line) ?></div>
            <button class="copy-btn" id="cbtn" onclick="cp()"><span>Copy</span></button>
        </div>
    </div>
    <?php endif; ?>

    <!-- SITUATION -->
    <?php if ($s1): ?>
    <div class="card full">
        <div class="card-head">
            <div class="card-ico" style="background:#f0fdf4;">📍</div>
            <span class="card-lbl">1 · The Situation</span>
        </div>
        <div class="card-bd">
            <div class="prose"><?= fmt($s1) ?></div>
        </div>
    </div>
    <?php endif; ?>

    <!-- CORE OPPORTUNITY -->
    <?php if ($s3): ?>
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:var(--sig-dim);">🎯</div>
            <span class="card-lbl">3 · Core Opportunity</span>
        </div>
        <div class="card-bd">
            <div class="prose"><?= fmt($s3) ?></div>
        </div>
    </div>
    <?php endif; ?>

    <!-- LEAD / HOLD -->
    <?php if ($s4): ?>
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:var(--acc-dim);">⚡</div>
            <span class="card-lbl">4 · Lead With / Hold Back</span>
        </div>
        <div class="card-bd">
            <div class="lead-g">
                <div class="col-lead">
                    <div class="lead-hd">Lead With First</div>
                    <div class="lead-list">
                        <?php if ($leads): foreach ($leads as $l): ?>
                        <div class="lead-item"><?= fmt($l) ?></div>
                        <?php endforeach; else: ?>
                        <div class="lead-item prose" style="background:transparent;border:none;padding:0;"><?= fmt($s4) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-hold">
                    <div class="lead-hd">Hold Back For Later</div>
                    <div class="lead-list">
                        <?php if ($holds): foreach ($holds as $h): ?>
                        <div class="lead-item"><?= fmt($h) ?></div>
                        <?php endforeach; else: ?>
                        <div class="lead-item" style="color:var(--muted);font-style:italic;background:transparent;border:none;padding:0;font-size:.82rem;">Hold back items will appear here when the AI provides them.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- TALKING POINTS -->
    <?php if ($pts): ?>
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:var(--purp-dim);">💡</div>
            <span class="card-lbl">5 · Talking Points</span>
        </div>
        <div class="card-bd">
            <div class="pts">
                <?php foreach (array_values($pts) as $i => $p): ?>
                <div class="pt">
                    <div class="pt-n"><?= $i+1 ?></div>
                    <div class="pt-t"><?= fmt($p) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php elseif ($s5): ?>
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:var(--purp-dim);">💡</div>
            <span class="card-lbl">5 · Talking Points</span>
        </div>
        <div class="card-bd"><div class="prose"><?= fmt($s5) ?></div></div>
    </div>
    <?php endif; ?>

    <!-- OBJECTIONS -->
    <?php if (!empty($objs)): ?>
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:var(--sig-dim);">🛡</div>
            <span class="card-lbl">6 · Objections &amp; Responses</span>
        </div>
        <div class="card-bd">
            <div class="obj-note">Tap an objection to see the response.</div>
            <div class="obj-list">
                <?php foreach ($objs as $o): ?>
                <div class="obj" onclick="this.classList.toggle('open')">
                    <div class="obj-q">
                        <div class="obj-q-txt"><?= htmlspecialchars($o['q']) ?></div>
                        <span class="obj-chev">▼</span>
                    </div>
                    <?php if ($o['a']): ?>
                    <div class="obj-a"><?= fmt($o['a']) ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php elseif ($s6): ?>
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:var(--sig-dim);">🛡</div>
            <span class="card-lbl">6 · Objections &amp; Responses</span>
        </div>
        <div class="card-bd"><div class="prose"><?= fmt($s6) ?></div></div>
    </div>
    <?php endif; ?>

    <!-- CAUTION -->
    <?php if ($s7): ?>
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:var(--warn-dim);">⚠️</div>
            <span class="card-lbl">7 · One Thing To Watch</span>
        </div>
        <div class="card-bd">
            <div class="caut-box">
                <span class="caut-ico">⚠️</span>
                <div class="caut-txt"><?= fmt($s7) ?></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- THE ASK -->
    <?php if ($s8): ?>
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:var(--green-dim);">✅</div>
            <span class="card-lbl">8 · The Ask</span>
        </div>
        <div class="card-bd">
            <div class="ask-box">
                <span class="ask-ico">🎯</span>
                <div class="ask-txt"><?= fmt($s8) ?></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- TAKEAWAY -->
    <?php if ($takeaway): ?>
    <div class="full">
        <div class="takeaway">
            <div class="take-pip">★</div>
            <div class="take-txt"><?= htmlspecialchars($takeaway) ?></div>
        </div>
    </div>
    <?php endif; ?>

</div><!-- /g2 -->
<?php endif; ?>
</div><!-- /panel-brief -->


<!-- ══════════════════════════════════════════════ -->
<!-- DOSSIER TAB                                    -->
<!-- ══════════════════════════════════════════════ -->
<div class="panel" id="panel-dossier">

<div style="display:flex;align-items:center;gap:.6rem;font-size:.72rem;color:var(--muted);margin-bottom:1rem;flex-wrap:wrap;">
    <strong style="color:var(--soft);">Key:</strong>
    <span class="b-nf">○ Not found</span>
    <span class="b-cc">Category context</span>
    <span class="b-lim">⚠ Unverified</span>
</div>

<div class="g2">

    <div class="dos-card">
        <div class="dos-head"><span class="dos-ico">🏢</span><span class="dos-ttl">Business Fundamentals</span></div>
        <div class="dos-bd"><?= render_dossier_section($d_fund) ?></div>
    </div>

    <div class="dos-card">
        <div class="dos-head"><span class="dos-ico">⭐</span><span class="dos-ttl">Reputation Signals</span></div>
        <div class="dos-bd"><?= render_dossier_section($d_rep) ?></div>
    </div>

    <div class="dos-card full">
        <div class="dos-head"><span class="dos-ico">📱</span><span class="dos-ttl">Digital &amp; Marketing Presence</span></div>
        <div class="dos-bd"><?= render_dossier_section($d_dig) ?></div>
    </div>

    <div class="dos-card">
        <div class="dos-head"><span class="dos-ico">🏁</span><span class="dos-ttl">Competitive Context</span></div>
        <div class="dos-bd"><?= render_dossier_section($d_comp) ?></div>
    </div>

    <div class="dos-card">
        <div class="dos-head"><span class="dos-ico">📅</span><span class="dos-ttl">Timing &amp; Urgency</span></div>
        <div class="dos-bd"><?= render_dossier_section($d_time) ?></div>
    </div>

</div>
</div><!-- /panel-dossier -->

</div><!-- /area -->

<div id="toast"></div>

<script>
var savedId = <?= $saved_id ?>;

function sw(name, btn) {
    document.querySelectorAll('.panel').forEach(function(p){ p.classList.remove('on'); });
    document.querySelectorAll('.tab').forEach(function(b){ b.classList.remove('on'); });
    document.getElementById('panel-'+name).classList.add('on');
    btn.classList.add('on');
}

function cp() {
    var t = document.getElementById('ol').innerText;
    navigator.clipboard.writeText(t).then(function(){
        var b = document.getElementById('cbtn');
        b.classList.add('ok');
        b.querySelector('span').textContent = 'Copied!';
        setTimeout(function(){ b.classList.remove('ok'); b.querySelector('span').textContent='Copy'; }, 2000);
    });
}

function saveSearch() {
    var btn = document.getElementById('save-btn');
    btn.textContent = 'Saving…';
    btn.disabled = true;

    var body = new FormData();
    if (savedId) body.append('id', savedId);

    fetch('save_search.php', { method:'POST', body: body })
        .then(function(r){ return r.json(); })
        .then(function(d){
            if (d.status === 'saved') {
                savedId = d.id;
                btn.textContent = '✓ Saved';
                btn.classList.add('saved');
                btn.disabled = false;
                toast('Search saved successfully.');
            } else {
                btn.textContent = '↓ Save';
                btn.disabled = false;
                toast('Save failed: ' + (d.message || 'unknown error'));
            }
        })
        .catch(function(){
            btn.textContent = '↓ Save';
            btn.disabled = false;
            toast('Save failed — check database config.');
        });
}

function toast(msg) {
    var el = document.getElementById('toast');
    el.textContent = msg;
    el.classList.add('show');
    setTimeout(function(){ el.classList.remove('show'); }, 3500);
}
</script>
</body>
</html>
