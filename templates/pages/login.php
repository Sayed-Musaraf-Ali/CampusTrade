<?php /* Login page view */ ?>

<div class="form-container animate">
  <h2 style="font-size: 2.8rem; text-align: center; margin-bottom: 1rem; font-weight: 900;">Sign In to CampusTrade</h2>
  <p style="text-align: center; color: var(--text-muted); margin-bottom: 3rem;">Access your dashboard, manage listings, and chat with sellers.</p>
  <?php if ($message): ?><div style="background: var(--accent); color: white; padding: 1.5rem; border-radius: 15px; margin-bottom: 2rem; text-align: center; font-weight: 700;"><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <form method="POST">
    <label>Email address</label>
    <input type="email" name="email" required placeholder="your@university.edu">
    <label>Password</label>
    <input type="password" name="password" required placeholder="••••••••">
    <button type="submit" name="login_submit" class="btn-cta" style="width: 100%; border: none; margin-top: 2rem; padding: 1.3rem; font-size: 1.3rem; cursor: pointer;">Sign In</button>
  </form>
  <p style="text-align:center; margin-top: 1.5rem; color: var(--text-muted);">Don’t have an account? <a href="?page=signup" style="color: var(--primary); font-weight: 700;">Create one</a>.</p>
</div>
