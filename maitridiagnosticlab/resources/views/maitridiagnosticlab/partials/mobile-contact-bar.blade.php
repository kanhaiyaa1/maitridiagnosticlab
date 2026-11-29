<!-- Mobile call / WhatsApp bar -->
<style>
.mobile-contact-bar { display: none; }
@media (max-width: 768px) {
  .mobile-contact-bar { display: flex; position: fixed; left: 0; right: 0; bottom: 0; z-index: 99999; box-shadow: 0 -2px 10px rgba(0,0,0,.18); }
  .mobile-contact-bar a { flex: 1; text-align: center; padding: 14px 8px; font: 600 16px/1.2 Arial, Helvetica, sans-serif; color: #ffffff; text-decoration: none; }
  .mobile-contact-bar .mcb-call { background: #1d5fa8; }
  .mobile-contact-bar .mcb-wa { background: #178a45; }
  body { padding-bottom: 52px; }
  .whatsapp-float { display: none !important; }
}
</style>
<div class="mobile-contact-bar">
  <a class="mcb-call" href="tel:+918708920805" aria-label="Call Maitri Diagnostic Lab">Call Now</a>
  <a class="mcb-wa" href="https://wa.me/918708920805" target="_blank" rel="noopener" aria-label="Chat with Maitri Diagnostic Lab on WhatsApp">WhatsApp</a>
</div>
