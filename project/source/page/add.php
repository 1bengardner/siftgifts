<!DOCTYPE html>
<html>
  <?php define('TITLE', 'Add a new gift'); ?>
  <?php include 'head.php'; ?>
  <body>
    <?php include 'header.php'; ?>
    <?php require_once '../action/authenticate.php'; ?>
    <form id="request-form" enctype="multipart/form-data" onsubmit="request()">
      <h2>Add to your wishlist!</h2>
      <div>
        <input id="name" type="name" placeholder="Gift name" maxlength="255" required />
      </div>
      <div>
        <input id="url" type="url" placeholder="URL link" maxlength="255" />
        <span id="url-link"></span>
      </div>
      <div>
        <input id="price" type="number" step="0.01" placeholder="Price" maxlength="10">
      </div>
      <div>
        <textarea id="comments" class="comments" placeholder="Additional comments?" maxlength="255"></textarea>
      </div>
      <div>
        <input id="most-wanted" type="checkbox" /><label for="most-wanted">Most wanted?</label>
      </div>
      <div>
        <input id="unreservable" type="checkbox" /><label for="unreservable">Unreservable?</label>
      </div>
      <div class="unreservable-info">
        <p>Check this box if you want this wish to stay on your wishlist until you remove it.</p>
        <p>It can be useful for links to other wishlists.</p>
      </div>
      <div>
        <input class="submit-button" type="submit" value="🎁 Add gift"/>
      </div>
      <?php include 'notification-box.php'; ?>
      <div class="links-section">
        <a class="link" href="wishlist">⬅️ Return to wishlist</a>
      </div>
    </form>
  </body>
  <script src="/page/js/gift-config.js" type="text/javascript"></script>
  <script src="/page/js/request.js" type="text/javascript"></script>
  <script src="/page/js/extra-flavour.js" type="text/javascript"></script>
</html>