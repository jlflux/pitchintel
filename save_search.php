<?php
/**
 * save_search.php
 * Saves or updates the current search result to the database
 * Called via fetch() from results.php
 * Returns JSON {status, id, message}
 */

session_start();
header('Content-Type: application/json');

$output = $_SESSION['pi_output'] ?? null;
if (!$output) {
    echo json_encode(['status' => 'error', 'message' => 'No search result in session.']);
    exit;
}

require_once 'db_config.php';

try {
    $db = db_connect();

    // Check if we're updating an existing saved search
    $existing_id = (int)($_POST['id'] ?? 0);

    $params = [
        'business_name' => $output['business_name']     ?? '',
        'city_state'    => $output['city_state']        ?? '',
        'category'      => $output['business_category'] ?? '',
        'media_product' => $output['media_product']     ?? '',
        'interaction'   => $output['interaction_type']  ?? '',
        'rep_notes'     => $_SESSION['pi_inputs']['rep_notes'] ?? '',
        'dossier_raw'   => $output['dossier']           ?? '',
        'brief_raw'     => $output['brief']             ?? '',
        'full_output'   => json_encode($output),
    ];

    if ($existing_id) {
        // Update existing
        $stmt = $db->prepare("
            UPDATE saved_searches SET
                business_name = :business_name,
                city_state    = :city_state,
                category      = :category,
                media_product = :media_product,
                interaction   = :interaction,
                rep_notes     = :rep_notes,
                dossier_raw   = :dossier_raw,
                brief_raw     = :brief_raw,
                full_output   = :full_output,
                updated_at    = NOW()
            WHERE id = :id
        ");
        $params['id'] = $existing_id;
        $stmt->execute($params);
        echo json_encode(['status' => 'saved', 'id' => $existing_id, 'message' => 'Search updated.']);
    } else {
        // Insert new
        $stmt = $db->prepare("
            INSERT INTO saved_searches
                (business_name, city_state, category, media_product, interaction,
                 rep_notes, dossier_raw, brief_raw, full_output)
            VALUES
                (:business_name, :city_state, :category, :media_product, :interaction,
                 :rep_notes, :dossier_raw, :brief_raw, :full_output)
        ");
        $stmt->execute($params);
        $new_id = (int)$db->lastInsertId();
        // Store the ID in session so the Save button updates instead of duplicating
        $_SESSION['pi_saved_id'] = $new_id;
        echo json_encode(['status' => 'saved', 'id' => $new_id, 'message' => 'Search saved.']);
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
exit;
