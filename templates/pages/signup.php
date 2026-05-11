<?php /* Signup page view */ ?>

<div class="form-container animate">
  <h2 style="font-size: 2.8rem; text-align: center; margin-bottom: 1rem; font-weight: 900;">Create Your Campus Account</h2>
  <p style="text-align: center; color: var(--text-muted); margin-bottom: 3rem;">Join CampusTrade and start buying, selling, and renting on campus.</p>
  <?php if ($message): ?><div style="background: var(--accent); color: white; padding: 1.5rem; border-radius: 15px; margin-bottom: 2rem; text-align: center; font-weight: 700;"><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <form method="POST">
    <label>Full name</label>
    <input type="text" name="name" required placeholder="Your full name">
    <label>University email</label>
    <input type="email" name="email" required placeholder="your@university.edu">
    <label>Password</label>
    <input type="password" name="password" required placeholder="••••••••">
    <label>Confirm password</label>
    <input type="password" name="confirm_password" required placeholder="Re-enter password">
    <button type="submit" name="signup_submit" class="btn-cta" style="width: 100%; border: none; margin-top: 2rem; padding: 1.3rem; font-size: 1.3rem; cursor: pointer;">Create Account</button>
  </form>
  <p style="text-align:center; margin-top: 1.5rem; color: var(--text-muted);">Already have an account? <a href="?page=login" style="color: var(--primary); font-weight: 700;">Sign in</a>.</p>
</div>
