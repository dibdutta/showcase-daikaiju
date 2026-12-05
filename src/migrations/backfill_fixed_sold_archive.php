<?php
define("INCLUDE_PATH", "../");
require_once INCLUDE_PATH . "lib/inc.php";

if (!isset($_SESSION['adminLoginID'])) {
    die("Admin login required.");
}

$db = $GLOBALS['db_connect'];

// ── Form ────────────────────────────────────────────────────────────────────
if (!isset($_POST['auction_id'])) {
    echo "
    <form method='post' style='font-family:sans-serif;padding:20px;'>
        <h3>Backfill fixed-price auction to tbl_sold_archive</h3>
        <label>Auction ID (fixed price):
            <input type='number' name='auction_id' min='1' required style='margin-left:8px;'>
        </label>
        <button type='submit' style='margin-left:12px;'>Run</button>
    </form>";
    exit;
}

// ── Process ──────────────────────────────────────────────────────────────────
// Payments now archive fixed-price items automatically (syncFixedSoldArchive() in
// lib/function.php), so this page is only needed for sales made before that change.
$auction_id = (int)$_POST['auction_id'];
$results    = [];

$row_check = mysqli_fetch_assoc(mysqli_query($db,
    "SELECT auction_id, fk_auction_type_id, auction_is_sold FROM tbl_auction WHERE auction_id = $auction_id"));

if (!$row_check) {
    $results[] = "ERROR: auction_id=$auction_id not found in tbl_auction.";
} elseif ($row_check['fk_auction_type_id'] != 1) {
    $results[] = "ERROR: auction_id=$auction_id is not a fixed-price item (fk_auction_type_id={$row_check['fk_auction_type_id']}).";
} else {
    switch (syncFixedSoldArchive($auction_id)) {
        case 'archived':
            $r = mysqli_fetch_assoc(mysqli_query($db,
                "SELECT winnerName, soldamnt, invoice_generated_on FROM tbl_sold_archive
                 WHERE auction_id = $auction_id AND fk_auction_type_id = 1 ORDER BY id DESC LIMIT 1"));
            $results[] = "OK: auction_id=$auction_id inserted into tbl_sold_archive.";
            $results[] = "    winner  : \"" . htmlspecialchars($r['winnerName']) . "\"";
            $results[] = "    soldamnt: \${$r['soldamnt']}";
            $results[] = "    date    : {$r['invoice_generated_on']}";
            break;
        case 'exists':
            $results[] = "SKIPPED: auction_id=$auction_id already exists in tbl_sold_archive.";
            break;
        case 'skipped':
            $results[] = "ERROR: auction_id=$auction_id has no paid, non-cancelled buyer invoice.";
            break;
        default:
            $results[] = "ERROR: could not archive auction_id=$auction_id (see the PHP error log, [SOLD-ARCHIVE]).";
    }
}

echo "<pre style='font-family:monospace;padding:20px;'>"
    . implode("\n", $results)
    . "\n\n<a href=''>Run another</a>"
    . "</pre>";
?>
