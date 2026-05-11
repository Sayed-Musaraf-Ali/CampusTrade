<?php /* Buy or Rent listing page view */ ?>

<div style="padding: 6rem 10% 2rem; text-align: center;" class="animate">
  <h1 style="font-size: 3.5rem; font-weight: 900;"><?= ucfirst($page) ?> Section</h1>
  <p style="color: #4a5568; font-size: 1.3rem; margin-top: 1rem;">Direct peer-to-peer campus deals. No middleman fees.</p>
</div>

<div class="marketplace-grid animate">
  <?php
  $filtered = array_filter($items, function ($i) use ($page) {
    return $i['type'] === $page;
  });
  foreach ($filtered as $item):
  ?>
    <a href="?page=product&id=<?= $item['id'] ?>" class="card-link">
      <div class="card">
        <div class="card-img-container">
          <img src="<?= $item['img'] ?>" class="card-img" alt="Item">
          <span class="type-badge badge-<?= $item['type'] ?>"><?= $item['type'] ?></span>
        </div>
        <div class="card-body">
          <div class="card-cat"><?= $item['cat'] ?></div>
          <div class="card-title"><?= htmlspecialchars($item['name']) ?></div>
          <div class="card-price">₹<?= number_format($item['price']) ?></div>
          <div style="color: var(--primary); font-weight: 800; margin-top: auto;">Contact Seller &rarr;</div>
        </div>
        <div class="card-footer">
          <span>📍 <?= htmlspecialchars($item['address']) ?></span>
        </div>
      </div>
    </a>
  <?php endforeach; ?>
</div>
