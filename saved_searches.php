<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PitchIntel — Saved Searches</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
        --ink:     #0d1117;
        --soft:    #374151;
        --muted:   #6b7280;
        --surface: #ffffff;
        --ground:  #f3f4f7;
        --border:  #e5e7eb;
        --accent:  #c8972a;
        --signal:  #1d4ed8;
        --red:     #dc2626;
    }
    html { font-size: 14px; }
    body { min-height:100vh; background:var(--ground); color:var(--ink); font-family:'Inter',sans-serif; }

    header { background:var(--ink); padding:0 2rem; height:54px; display:flex; align-items:center; justify-content:space-between; }
    .logo { display:flex; align-items:center; gap:.35rem; text-decoration:none; }
    .logo-word { font-size:1.1rem; font-weight:700; color:#fff; letter-spacing:-.01em; }
    .logo-pip { width:5px; height:5px; background:var(--accent); border-radius:50%; }
    .hdr-right { display:flex; gap:.6rem; align-items:center; }
    .btn { padding:.38rem .85rem; border-radius:6px; font-family:'Inter',sans-serif; font-size:.78rem; font-weight:600; cursor:pointer; text-decoration:none; border:none; transition:all .15s; }
    .btn-ghost { background:rgba(255,255,255,.08); color:rgba(255,255,255,.65); }
    .btn-ghost:hover { background:rgba(255,255,255,.15); color:#fff; }
    .btn-gold { background:var(--accent); color:var(--ink); }
    .btn-gold:hover { background:#d9a72f; }

    .page-head { background:var(--surface); border-bottom:1px solid var(--border); padding:1.25rem 2rem; }
    .page-title { font-size:1.2rem; font-weight:700; color:var(--ink); }
    .page-sub { font-size:.8rem; color:var(--muted); margin-top:.2rem; }

    .content { max-width:960px; margin:0 auto; padding:1.5rem 2rem 4rem; }

    .empty { text-align:center; padding:3rem 1rem; color:var(--muted); }
    .empty-icon { font-size:2.5rem; margin-bottom:.75rem; }
    .empty p { font-size:.9rem; }
    .empty a { color:var(--signal); text-decoration:underline; }

    table { width:100%; border-collapse:collapse; background:var(--surface); border-radius:10px; overflow:hidden; border:1px solid var(--border); }
    thead tr { background:var(--ground); }
    th { padding:.65rem 1rem; text-align:left; font-size:.68rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); border-bottom:1px solid var(--border); }
    td { padding:.85rem 1rem; font-size:.85rem; color:var(--soft); border-bottom:1px solid var(--border); vertical-align:middle; }
    tr:last-child td { border-bottom:none; }
    tr:hover td { background:#f9fafb; }

    .biz-cell { font-weight:600; color:var(--ink); }
    .biz-meta { font-size:.75rem; color:var(--muted); margin-top:.15rem; font-weight:400; }

    .date-cell { font-size:.78rem; color:var(--muted); white-space:nowrap; }

    .actions { display:flex; gap:.4rem; align-items:center; }
    .act-btn { padding:.3rem .65rem; border-radius:5px; font-family:'Inter',sans-serif; font-size:.72rem; font-weight:600; cursor:pointer; text-decoration:none; border:1px solid var(--border); transition:all .15s; background:var(--surface); color:var(--soft); }
    .act-btn:hover { background:var(--ground); }
    .act-btn.view  { background:var(--signal); color:#fff; border-color:var(--signal); }
    .act-btn.view:hover { background:#1e40af; }
    .act-btn.refresh { background:var(--accent); color:var(--ink); border-color:var(--accent); }
    .act-btn.refresh:hover { background:#d9a72f; }
    .act-btn.del   { color:var(--red); border-color:#fecaca; }
    .act-btn.del:hover { background:var(--red); color:#fff; border-color:var(--red); }

    .spinner { display:inline-block; width:12px; height:12px; border:2px solid rgba(255,255,255,.3); border-top-color:#fff; border-radius:50%; animation:spin .6s linear infinite; }
    @keyframes spin { to { transform:rotate(360deg); } }
    </style>
</head>
<body>
<?php
session_start();
require_once 'db_config.php';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    try {
        $db = db_connect();
        $stmt = $db->prepare("DELETE FROM saved_searches WHERE id = ?");
        $stmt->execute([(int)$_POST['delete_id']]);
    } catch (Exception $e) {}
    header('Location: saved_searches.php');
    exit;
}

// Handle load — put saved output back into session and redirect to results
if (isset($_GET['load'])) {
    try {
        $db = db_connect();
        $stmt = $db->prepare("SELECT * FROM saved_searches WHERE id = ?");
        $stmt->execute([(int)$_GET['load']]);
        $row = $stmt->fetch();
        if ($row) {
            $saved_output = json_decode($row['full_output'], true);
            if ($saved_output) {
                $_SESSION['pi_output']   = $saved_output;
                $_SESSION['pi_saved_id'] = (int)$row['id'];
                header('Location: results.php');
                exit;
            }
        }
    } catch (Exception $e) {}
    header('Location: saved_searches.php?error=1');
    exit;
}

// Handle refresh — re-run pipeline with saved inputs
if (isset($_GET['refresh'])) {
    try {
        $db = db_connect();
        $stmt = $db->prepare("SELECT * FROM saved_searches WHERE id = ?");
        $stmt->execute([(int)$_GET['refresh']]);
        $row = $stmt->fetch();
        if ($row) {
            $_SESSION['pi_inputs'] = [
                'business_name'     => $row['business_name'],
                'city_state'        => $row['city_state'],
                'business_category' => $row['category'],
                'media_product'     => $row['media_product'],
                'interaction_type'  => $row['interaction'],
                'rep_notes'         => $row['rep_notes'] ?? '',
            ];
            $_SESSION['pi_saved_id'] = (int)$row['id']; // So save will UPDATE not INSERT
            unset($_SESSION['pi_output']);
            header('Location: loading.php');
            exit;
        }
    } catch (Exception $e) {}
}

// Fetch all saved searches
$searches = [];
$db_error = null;
try {
    $db = db_connect();
    $searches = $db->query("SELECT * FROM saved_searches ORDER BY updated_at DESC")->fetchAll();
} catch (Exception $e) {
    $db_error = $e->getMessage();
}
?>

<header>
    <a class="logo" href="search.php">
        <span class="logo-word">PitchIntel</span>
        <span class="logo-pip"></span>
    </a>
    <div class="hdr-right">
        <a class="btn btn-ghost" href="search.php">← New Search</a>
    </div>
</header>

<div class="page-head">
    <div class="page-title">Saved Searches</div>
    <div class="page-sub">View, reload, or refresh any previous search</div>
</div>

<div class="content">

<?php if ($db_error): ?>
<div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:1rem 1.25rem;color:#991b1b;font-size:.85rem;">
    <strong>Database error:</strong> <?= htmlspecialchars($db_error) ?>
    <div style="margin-top:.5rem;">Make sure you've filled in <code>db_config.php</code> and run <code>setup_db.php</code>.</div>
</div>

<?php elseif (empty($searches)): ?>
<div class="empty">
    <div class="empty-icon">🔍</div>
    <p>No saved searches yet.</p>
    <p style="margin-top:.5rem;"><a href="search.php">Run your first search →</a></p>
</div>

<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Business</th>
            <th>Selling</th>
            <th>Call Type</th>
            <th>Saved</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($searches as $s): ?>
        <tr>
            <td>
                <div class="biz-cell"><?= htmlspecialchars($s['business_name']) ?></div>
                <div class="biz-meta"><?= htmlspecialchars($s['city_state']) ?> · <?= htmlspecialchars($s['category']) ?></div>
            </td>
            <td><?= htmlspecialchars(ucwords($s['media_product'])) ?></td>
            <td><?= htmlspecialchars(ucwords(strtok($s['interaction'],' —'))) ?></td>
            <td class="date-cell"><?= date('M j, Y', strtotime($s['updated_at'])) ?><br><span style="font-size:.72rem;"><?= date('g:ia', strtotime($s['updated_at'])) ?></span></td>
            <td>
                <div class="actions">
                    <a class="act-btn view" href="saved_searches.php?load=<?= $s['id'] ?>">View</a>
                    <a class="act-btn refresh" href="saved_searches.php?refresh=<?= $s['id'] ?>" title="Re-run this search with fresh AI output">↺ Refresh</a>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this saved search?')">
                        <input type="hidden" name="delete_id" value="<?= $s['id'] ?>">
                        <button type="submit" class="act-btn del">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

</div>
</body>
</html>
