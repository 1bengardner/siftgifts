<!DOCTYPE html>
<html>
  <?php
  require_once '../util/utilities.php';
  require_once '../data/gift.php';
  require_once '../action/authenticate.php';

  $back_url = isset($_GET['return-to']) ? $_GET['return-to'] : "wishlist";
  $gift = null;
  if (isset($_POST['gift'])) {
    // Get gift from db
    $stmt = "SELECT * FROM gift WHERE id=? AND user=? AND active=1";
    $res = Database::run_statement(Database::get_connection(), $stmt, [$_POST['gift'], $_SESSION['id']]);
    $gift_data = $res->fetch_assoc();
    if (!is_null($gift_data)) {
      $gift = new Gift($gift_data);
    }    
  }
  ?>
  <?php define('TITLE', 'Edit a gift'); ?>
  <?php include 'head.php'; ?>
  <body>
    <?php include 'header.php'; ?>
    <form action="/action/submit-edit-gift.php?return-to=<?php echo rawurlencode($back_url); ?>" id="edit-form" method="post">
      <?php
      if (is_null($gift)) {
      ?>
      <h2>Select a gift to edit.</h2>
      <?php
      } else {
      ?>
      <input name="id" type="hidden" value="<?php echo $gift->id; ?>" />
      <h2>Editing <em id="name-heading"><?php echo htmlentities($gift->name); ?></em></h2>
      <div>
        <input name="name" type="name" placeholder="Gift name" maxlength="255" value="<?php echo htmlentities($gift->name); ?>" required />
      </div>
      <div>
        <input id="url" name="url" type="url" placeholder="URL link" maxlength="255" value="<?php echo htmlentities($gift->url); ?>" />
        <span id="url-link"></span>
      </div>
      <div>
        <input name="price" type="number" step="0.01" placeholder="Price" maxlength="10" value="<?php echo htmlentities($gift->price); ?>">
      </div>
      <div>
        <textarea name="comments" class="comments" placeholder="Additional comments?" maxlength="255"><?php echo $gift->notes; ?></textarea>
      </div>
      <div>
        <input id="most-wanted" name="most-wanted" type="checkbox"
        <?php
          require_once '../util/db_enums.php';
          if ($gift->priority > 0) echo 'checked';
        ?>
        ><label for="most-wanted">Most wanted?</label>
      </div>
      <div>
        <input id="unreservable" name="unreservable" type="checkbox"
        <?php
          require_once '../util/db_enums.php';
          if ($gift->mode === DbEnum\GiftMode::ExternalRegistry) echo 'checked';
        ?>
        ><label for="unreservable">Unreservable?</label>
      </div>
      <div>
        <input class="submit-button" type="submit" value="✍ Save changes"/>
      </div>
      <?php
      }
      ?>
      <?php include 'notification-box.php'; ?>
      <div class="links-section">
        <a class="link" href=<?php echo $back_url; ?>>⬅️ Return to wishlist</a>
      </div>
    </form>
  </body>
  <script src="/page/js/gift-config.js" type="text/javascript"></script>
  <script src="/page/js/extra-flavour.js" type="text/javascript"></script>
</html>