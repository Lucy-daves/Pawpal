<?php // php/footer.php – Shared footer ?>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-paw-pattern"></div>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <div class="footer-logo">🐾 PawPal</div>
          <p>Connecting hearts and paws since 2024. Every pet deserves a loving home.</p>
          <div class="footer-social">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
          </div>
        </div>
        <div class="footer-col">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="pets.php">Adopt a Pet</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="index.php#stories">Success Stories</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Services</h4>
          <ul>
            <li><a href="services.php?s=grooming">Grooming</a></li>
            <li><a href="services.php?s=vet">Vet Checkup</a></li>
            <li><a href="services.php?s=walking">Pet Walking</a></li>
            <li><a href="services.php?s=boarding">Boarding</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Contact Us</h4>
          <ul>
            <li><i class="fas fa-phone"></i> +63 912 345 6789</li>
            <li><i class="fas fa-envelope"></i> hello@pawpal.com</li>
            <li><i class="fas fa-map-marker-alt"></i> Manila, Philippines</li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>© <?= date('Y') ?> PawPal. Made with ❤️ for every paw.</p>
      </div>
    </div>
  </footer>

  <!-- Adoption Modal -->
  <div class="modal-overlay" id="adoptModal">
    <div class="modal">
      <button class="modal-close" id="modalClose">✕</button>
      <div class="modal-header">
        <div class="modal-pet-emoji" id="modalEmoji">🐶</div>
        <h3 id="modalPetName">Pet Name</h3>
        <p id="modalPetBreed">Breed · Age</p>
      </div>
      <div class="modal-body">
        <div class="modal-traits" id="modalTraits"></div>
        <p class="modal-story" id="modalStory"></p>
        <a href="adoption.php" id="modalAdoptLink" class="btn btn-primary modal-adopt-btn">
          <i class="fas fa-heart"></i> Start Adoption Process
        </a>
      </div>
    </div>
  </div>

  <script src="js/script.js"></script>
</body>
</html>
