<?php /* Sell page view */ ?>

<div class="form-container animate">
  <h2 style="font-size: 2.8rem; text-align: center; margin-bottom: 1rem; font-weight: 900;">List an Item</h2>
  <p style="text-align: center; color: var(--text-muted); margin-bottom: 3rem;">Post your ad to the entire campus community in seconds.</p>

  <?php if ($message): ?><div style="background: var(--accent); color: white; padding: 1.5rem; border-radius: 15px; margin-bottom: 2rem; text-align: center; font-weight: 700;"><?= htmlspecialchars($message) ?></div><?php endif; ?>

  <form method="POST" id="sellForm">
    <label>What are you listing?</label>
    <input type="text" name="name" required placeholder="e.g. MacBook Air M1 or Physics Volume 1">

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1.5rem;">
      <div>
        <label>Category</label>
        <select name="category">
          <option>Books</option>
          <option>Electronics</option>
          <option>Study Materials</option>
          <option>Hostel Essentials</option>
          <option>Bikes</option>
        </select>
      </div>
      <div>
        <label>Price (₹)</label>
        <input type="number" name="price" required placeholder="500">
      </div>
    </div>

    <label>Your Phone Number</label>
    <input type="text" name="phone" required placeholder="+91 00000-00000">

    <label>Pickup Location</label>
    <input type="text" name="address" required placeholder="e.g. Science Block, Room 302">

    <label>Product Description</label>
    <textarea rows="5" name="desc" placeholder="Details about condition, age, reasons for selling..."></textarea>

    <label>Product Image</label>
    <div class="image-preview-box" onclick="document.getElementById('fileInput').click()">
      <span id="uploadText">📸 Click to upload product photo</span>
      <input type="file" id="fileInput" accept="image/*" style="display:none" onchange="handleFile(this)">
      <input type="hidden" name="image_data" id="imageData">
      <img id="previewImg" alt="Preview">
    </div>

    <button type="submit" name="sell_submit" class="btn-cta" style="width: 100%; border: none; margin-top: 3rem; padding: 1.3rem; font-size: 1.3rem; cursor: pointer;">Post Your Ad Now</button>
  </form>
</div>
