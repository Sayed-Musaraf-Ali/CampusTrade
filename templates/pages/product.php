<?php /* Product detail page view */ ?>

<?php
$id = $_GET['id'] ?? null;
$item = null;
foreach ($items as $i) {
  if ($i['id'] == $id) {
    $item = $i;
    break;
  }
}
?>

<?php if ($item): ?>
  <div class="product-layout animate">
    <div class="product-main-view">
      <img src="<?= $item['img'] ?>" alt="Product">
      <div class="product-content">
        <h2 style="font-size: 3rem; margin-bottom: 1.5rem; font-weight: 900; color: #1a1a1a;"><?= htmlspecialchars($item['name']) ?></h2>
        <div style="margin-bottom: 2rem; display: flex; gap: 15px;">
          <span style="background: var(--bg); color: var(--primary); padding: 12px 22px; border-radius: 12px; font-weight: 800; font-size: 0.95rem; border: 1px solid rgba(0,168,255,0.1);"><?= $item['cat'] ?></span>
          <span style="background: #f1f2f6; padding: 12px 22px; border-radius: 12px; font-weight: 800; font-size: 0.95rem;"><?= strtoupper($item['type']) ?></span>
        </div>
        <p style="color: #4a5568; line-height: 2; font-size: 1.25rem;"><?= nl2br(htmlspecialchars($item['desc'])) ?></p>
      </div>
    </div>

    <div class="product-sidebar">
      <div class="seller-sidebar">
        <div style="font-size: 3.5rem; font-weight: 900; color: #1a1a1a; margin-bottom: 0.5rem; letter-spacing: -1px;">₹<?= number_format($item['price']) ?></div>
        <p style="color: var(--accent); margin-bottom: 3rem; font-weight: 800; font-size: 1.1rem;">Verified Active Ad</p>

        <h3 style="margin-bottom: 1.5rem; font-size: 1.4rem; font-weight: 800; color: #2d3748;">Seller Details</h3>
        <div class="contact-row">
          <span style="font-size: 1.8rem;">👤</span>
          <div>
            <div style="font-weight: 800; font-size: 1.1rem;"><?= htmlspecialchars($item['seller']) ?></div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">Trusted Student Seller</div>
          </div>
        </div>
        <div class="contact-row">
          <span style="font-size: 1.8rem;">📞</span>
          <div>
            <div style="font-weight: 800; font-size: 1.1rem;"><?= htmlspecialchars($item['phone']) ?></div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">Direct Line / WhatsApp</div>
          </div>
        </div>
        <div class="contact-row">
          <span style="font-size: 1.8rem;">📍</span>
          <div>
            <div style="font-weight: 800; font-size: 1.1rem;"><?= htmlspecialchars($item['address']) ?></div>
            <div style="font-size: 0.85rem; color: var(--text-muted);">In-Person Pickup Only</div>
          </div>
        </div>

        <form method="POST" style="margin-top: 2.5rem;">
          <textarea placeholder="Type a quick message to <?= htmlspecialchars($item['seller']) ?>..." style="height: 120px; margin-bottom: 1.5rem; background: #fff; width: 100%; border: 1px solid #edf2f7; border-radius: 18px; padding: 1rem; font-size: 1rem;"></textarea>
          <button type="submit" name="msg_submit" class="btn-cta" style="width: 100%; border: none; font-size: 1.2rem; padding: 1.2rem; cursor: pointer;">Send Instant Message</button>
        </form>
        <?php if ($message): ?><p style="color: var(--accent); text-align: center; margin-top: 1.5rem; font-weight: 800;"><?= htmlspecialchars($message) ?></p><?php endif; ?>
      </div>
    </div>
  </div>
<?php else: ?>
  <div style="padding: 6rem 10% 2rem; text-align:center;" class="animate">
    <h1 style="font-size: 3rem; font-weight: 900;">Item not found</h1>
    <p style="margin-top: 1rem; color: #4a5568;">The item you’re looking for is no longer available. <a href="?page=home" style="color: var(--primary);">Return home</a>.</p>
  </div>
<?php endif; ?>
