<?php /* Home page view */ ?>

<section class="hero animate">
  <h1>Trade Better. Save More.</h1>
  <p>The exclusive marketplace for our university community. Find affordable textbooks, electronics, and dorm gear right on your campus.</p>
  <form method="GET" action="" class="search-container">
    <input type="hidden" name="page" value="home">
    <?php if ($current_cat): ?>
      <input type="hidden" name="cat" value="<?= htmlspecialchars($current_cat) ?>">
    <?php endif; ?>
    <input type="text" name="q" value="<?= htmlspecialchars($search_query) ?>" placeholder="Search for books, laptops, cycles...">
    <button type="submit">Search</button>
  </form>
</section>

<div class="category-grid animate">
  <a href="?page=home&cat=Books" class="cat-chip <?= ($current_cat == 'Books') ? 'active' : '' ?>">📚 Books</a>
  <a href="?page=home&cat=Electronics" class="cat-chip <?= ($current_cat == 'Electronics') ? 'active' : '' ?>">💻 Electronics</a>
  <a href="?page=home&cat=Study Materials" class="cat-chip <?= ($current_cat == 'Study Materials') ? 'active' : '' ?>">✍️ Study Material</a>
  <a href="?page=home&cat=Bikes" class="cat-chip <?= ($current_cat == 'Bikes') ? 'active' : '' ?>">🚲 Cycles</a>
  <a href="?page=home&cat=Hostel Essentials" class="cat-chip <?= ($current_cat == 'Hostel Essentials') ? 'active' : '' ?>">🏠 Hostel Gear</a>
  <?php if ($current_cat): ?><a href="?page=home" style="margin-left: 20px; color: var(--primary); font-weight: 800; text-decoration: none;">&times; Clear Filter</a><?php endif; ?>
</div>

<h2 style="text-align: center; margin-top: 4rem; font-size: 2.8rem; font-weight: 900;">
  <?php if ($search_query): ?>
    Search results for "<?= htmlspecialchars($search_query) ?>"
  <?php else: ?>
    <?= $current_cat ? "Items in $current_cat" : "Latest Listings" ?>
  <?php endif; ?>
</h2>

<?php if (empty($displayItems)): ?>
  <p style="text-align:center; margin-top:3rem; font-size:1.2rem; color:#4a5568;">No listings match your search or category filter. Try a different keyword.</p>
<?php endif; ?>

<div class="marketplace-grid animate">
  <?php foreach ($displayItems as $item): ?>
    <a href="?page=product&id=<?= $item['id'] ?>" class="card-link">
      <div class="card">
        <div class="card-img-container">
          <img src="<?= $item['img'] ?>" class="card-img" alt="Item">
          <span class="type-badge badge-<?= $item['type'] ?>"><?= $item['type'] ?></span>
        </div>
        <div class="card-body">
          <div class="card-cat"><?= $item['cat'] ?></div>
          <div class="card-title"><?= htmlspecialchars($item['name']) ?></div>
          <div class="card-price">₹<?= number_format($item['price']) ?><small><?= ($item['type'] == 'rent') ? '/day' : '' ?></small></div>
          <div style="color: var(--primary); font-weight: 800; margin-top: auto; font-size: 1rem;">View Details &rarr;</div>
        </div>
        <div class="card-footer">
          <span>📍 <?= htmlspecialchars(explode(',', $item['address'])[0]) ?></span>
          <span style="font-weight: 800; color: var(--text);">👤 <?= htmlspecialchars($item['seller']) ?></span>
        </div>
      </div>
    </a>
  <?php endforeach; ?>
</div>
