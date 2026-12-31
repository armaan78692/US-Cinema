<a class="mobile-book" href="index.php#locations">Book tickets <span aria-hidden="true">↗</span></a>
<footer class="site-footer">
  <div class="container site-footer__top">
    <div class="site-footer__brand">
      <a class="brand" href="index.php" aria-label="US Cinemas home"><img src="assets/images/us-cinemas-logo.png" alt="US Cinemas"></a>
      <p>US Cinemas brings together refined comfort, thoughtful service, and high standards for a memorable cinema experience.</p>
    </div>
    <div class="site-footer__col"><h2>Explore</h2><a href="about-us.php">About Us</a><a href="gallery.php">Gallery</a><a href="developers.php">Developers</a><a href="franchise.php">Franchise</a></div>
    <div class="site-footer__col"><h2>Bookings</h2><a href="bulk-booking.php">Bulk Booking</a><a href="contact-us.php">Contact Us</a></div>
    <div class="site-footer__col"><h2>Get in touch</h2><a href="tel:<?= htmlspecialchars($site['phone_link'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['phone_display'], ENT_QUOTES, 'UTF-8') ?></a><a href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?></a></div>
    <div class="site-footer__socials" aria-label="Social media">
      <a href="<?= htmlspecialchars($site['social']['instagram'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="US Cinemas on Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3.6" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.4" cy="6.8" r="1.1"/></svg></a>
      <a href="<?= htmlspecialchars($site['social']['facebook'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="US Cinemas on Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V8c0-.9.3-1.5 1.6-1.5h1.7V3.7c-.3 0-1.4-.1-2.6-.1-2.6 0-4.4 1.6-4.4 4.5v1.8H7V13h2.8v8h3.7Z"/></svg></a>
      <a href="<?= htmlspecialchars($site['social']['youtube'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="US Cinemas on YouTube"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.2 3.6-6.2 3.6Z"/></svg></a>
      <a href="<?= htmlspecialchars($site['social']['linkedin'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="US Cinemas on LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5.2 7.7A2.1 2.1 0 1 0 5.2 3.5a2.1 2.1 0 0 0 0 4.2ZM3.4 9.3H7v11.2H3.4V9.3Zm5.8 0h3.4v1.5h.1a3.7 3.7 0 0 1 3.3-1.8c3.6 0 4.3 2.3 4.3 5.3v6.2h-3.6V15c0-1.3 0-3-1.9-3s-2.2 1.4-2.2 2.9v5.6H9.2V9.3Z"/></svg></a>
      <a href="<?= htmlspecialchars($site['social']['x'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="US Cinemas on X"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.9 2H22l-6.8 7.8L23.2 22H17l-4.9-7.4L5.7 22H2.6l7.3-8.4L2.2 2h6.4l4.4 6.9L18.9 2Zm-1.1 18h1.7L7.8 3.9H6L17.8 20Z"/></svg></a>
    </div>
  </div>
  <div class="container site-footer__bottom"><span>© <?= date('Y') ?> US Cinemas <span class="footer-credit">· Design and Developed By Hello World Studio.</span></span></div>
</footer>
<div class="lightbox" id="lightbox" aria-hidden="true"><button class="lightbox__close" type="button" aria-label="Close image">×</button><img src="" alt=""><div class="lightbox__nav" data-gallery-nav hidden><button type="button" data-gallery-prev aria-label="Previous photo">←</button><span data-gallery-count aria-live="polite"></span><button type="button" data-gallery-next aria-label="Next photo">→</button></div></div>
<script src="assets/js/site.js?v=1.4.19" defer></script>
</body>
</html>
