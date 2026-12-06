<?php
require_once '../util/utilities.php';
require_once '../data/gift.php';

// Get private gifts from db
$stmt = "SELECT * FROM gift WHERE wishlist=? AND active=1 ORDER BY (mode = ?) DESC, reserved ASC, priority DESC, id DESC";
require_once '../util/db_enums.php';
$res = Database::run_statement(Database::get_connection(), $stmt, [$_GET['id'], DbEnum\GiftMode::ExternalRegistry]);
$gifts = $res->fetch_all(MYSQLI_ASSOC);

foreach ($gifts as $gift_data) {
  $gift = new Gift($gift_data);
  include '../page/gift-template.php';
}
if (count($gifts) === 0) {
?>
<div class="widget focused center">
  <h2>No gifts added yet.</h2>
</div>
<?php
}
?>
<script src="/page/js/show-gifts.js" type="module"></script>
