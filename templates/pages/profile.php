<?php /* Profile page view */ ?>

<?php
$username = $_SESSION['username'] ?? 'Student';
$userItems = array_filter($items, function ($i) use ($username) {
  return $i['seller'] === $username || $i['seller'] === ($_SESSION['user'] ?? '');
});
$activeCount = count($userItems);
$totalMoney = array_reduce($userItems, function ($carry, $item) {
  return $carry + intval($item['price']);
}, 0);
$fakeProfit = intval($totalMoney * 0.35);
?>

<div class="dashboard animate">
  <div class="dash-header">
    <div>
      <h1 style="font-size: 2.5rem; font-weight: 900;">Welcome back, <?= htmlspecialchars($username) ?>!</h1>
      <p style="font-size: 1.1rem; color: var(--text-muted);">Your Campus Account ID: CT-PR-<?= rand(1000, 9999) ?></p>
    </div>
    <div style="background: var(--bg); padding: 1.5rem 2.5rem; border-radius: 25px; font-weight: 900; color: var(--primary); font-size: 1.1rem; border: 2px solid rgba(0,168,255,0.1);">
      Elite Seller Badge
    </div>
  </div>

  <div class="stats-row">
    <div class="stat-card">
      <h3><?= $activeCount ?></h3>
      <p>Active Listings</p>
    </div>
    <div class="stat-card">
      <h3>₹<?= number_format($totalMoney) ?></h3>
      <p>Estimated Sales Value</p>
    </div>
    <div class="stat-card" style="border-bottom: 6px solid var(--accent);">
      <h3 style="color: var(--accent);">₹<?= number_format($fakeProfit) ?></h3>
      <p>Estimated Profit</p>
    </div>
  </div>

  <div class="history-box">
    <h2 style="font-size: 2rem; font-weight: 900; margin-bottom: 0.5rem;">Your Trading History</h2>
    <p style="color: var(--text-muted); margin-bottom: 2.5rem; font-size: 1.1rem;">Manage your active listings and past transactions.</p>

    <div style="overflow-x: auto;">
      <table class="history-table" style="width: 100%; text-align: left;">
        <thead>
          <tr style="border-bottom: 2px solid #edf2f7; color: #718096; font-weight: 800;">
            <th style="padding: 1.5rem;">DATE</th>
            <th>ITEM NAME</th>
            <th>CATEGORY</th>
            <th>AMOUNT</th>
            <th>STATUS</th>
          </tr>
        </thead>
        <tbody style="font-size: 1.05rem;">
          <?php if ($activeCount > 0): ?>
            <?php foreach ($userItems as $item): ?>
              <tr style="border-bottom: 1px solid #f7fafc;">
                <td style="padding: 1.5rem; color: #a0aec0;"><?= date('d M Y') ?></td>
                <td style="font-weight: 800;"><?= htmlspecialchars($item['name']) ?></td>
                <td><?= htmlspecialchars($item['cat']) ?></td>
                <td style="font-weight: 900; color: <?= $item['type'] === 'buy' ? '#3182ce' : 'var(--accent)' ?>;">₹<?= number_format($item['price']) ?></td>
                <td><span style="background: #ebf8ff; color: #3182ce; padding: 6px 14px; border-radius: 8px; font-weight: 900; font-size: 0.8rem;">ACTIVE</span></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr style="border-bottom: 1px solid #f7fafc;">
              <td style="padding: 1.5rem; color: #a0aec0;">04 Apr 2026</td>
              <td style="font-weight: 800;">Sample Book Listing</td>
              <td>Books</td>
              <td style="font-weight: 900; color: var(--accent);">₹349</td>
              <td><span style="background: #e6fffa; color: #38b2ac; padding: 6px 14px; border-radius: 8px; font-weight: 900; font-size: 0.8rem;">SOLD</span></td>
            </tr>
            <tr style="border-bottom: 1px solid #f7fafc;">
              <td style="padding: 1.5rem; color: #a0aec0;">29 Mar 2026</td>
              <td style="font-weight: 800;">Sample Hostel Gear</td>
              <td>Hostel Essentials</td>
              <td style="font-weight: 900; color: #3182ce;">₹520</td>
              <td><span style="background: #ebf8ff; color: #3182ce; padding: 6px 14px; border-radius: 8px; font-weight: 900; font-size: 0.8rem;">BOUGHT</span></td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
