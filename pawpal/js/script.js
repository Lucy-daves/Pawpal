// ==============================
//   PawPal – Main JavaScript
// ==============================

// === PAGE LOADER ===
window.addEventListener('load', () => {
  setTimeout(() => {
    document.getElementById('pageLoader').classList.add('hidden');
  }, 1200);
});

// === CUSTOM CURSOR ===
const cursorPaw = document.getElementById('cursorPaw');
if (cursorPaw) {
  document.addEventListener('mousemove', e => {
    cursorPaw.style.left = e.clientX + 'px';
    cursorPaw.style.top = e.clientY + 'px';
  });
  document.addEventListener('click', e => {
    const paw = document.createElement('div');
    paw.className = 'click-paw';
    paw.textContent = '🐾';
    paw.style.left = e.clientX + 'px';
    paw.style.top = e.clientY + 'px';
    document.body.appendChild(paw);
    setTimeout(() => paw.remove(), 800);
  });
}

// === FLOATING PAWS BACKGROUND ===
const floatingPawsContainer = document.getElementById('floatingPaws');
if (floatingPawsContainer) {
  for (let i = 0; i < 12; i++) {
    const paw = document.createElement('span');
    paw.textContent = '🐾';
    paw.style.left = Math.random() * 100 + '%';
    paw.style.animationDuration = (8 + Math.random() * 14) + 's';
    paw.style.animationDelay = (Math.random() * 10) + 's';
    paw.style.fontSize = (16 + Math.random() * 16) + 'px';
    floatingPawsContainer.appendChild(paw);
  }
}

// === NAVBAR SCROLL ===
const navbar = document.getElementById('navbar');
if (navbar) {
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 50);
    updateActiveNav();
  });
}

function updateActiveNav() {
  const sections = ['home', 'pets', 'services', 'stories'];
  const navLinks = document.querySelectorAll('.nav-link');
  let current = '';
  sections.forEach(id => {
    const el = document.getElementById(id);
    if (el && window.scrollY >= el.offsetTop - 120) current = id;
  });
  navLinks.forEach(link => {
    link.classList.toggle('active', link.getAttribute('href') === '#' + current);
  });
}

// === HAMBURGER MENU ===
const hamburger = document.getElementById('hamburger');
const navLinks = document.getElementById('navLinks');
if (hamburger && navLinks) {
  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('open');
  });
}

// === PET DATA ===
const pets = [
  {
    id: 1, name: 'Bruno', breed: 'Golden Retriever', age: '2 years', type: 'dog',
    emoji: '🐶', traits: ['Loves fetch 🎾', 'Kid-friendly', 'Energetic'],
    energy: 5, story: '"Bruno loves chasing balls in the park and cuddles on rainy days. He\'s great with kids and other dogs."'
  },
  {
    id: 2, name: 'Luna', breed: 'Persian Cat', age: '1.5 years', type: 'cat',
    emoji: '🐱', traits: ['Calm & gentle', 'Indoor lover', 'Affectionate'],
    energy: 2, story: '"Luna chases butterflies and cuddles during rainy afternoons. A true lap cat with the softest purr."'
  },
  {
    id: 3, name: 'Max', breed: 'Labrador', age: '3 years', type: 'dog',
    emoji: '🐕', traits: ['Super friendly', 'Loves water', 'Playful'],
    energy: 4, story: '"Max is the friendliest dog you\'ll ever meet. He loves swimming and will play fetch for hours."'
  },
  {
    id: 4, name: 'Coco', breed: 'Holland Lop Bunny', age: '8 months', type: 'rabbit',
    emoji: '🐰', traits: ['Loves veggies 🥕', 'Very curious', 'Gentle'],
    energy: 3, story: '"Coco hops around exploring everything. She loves fresh veggies and being gently petted."'
  },
  {
    id: 5, name: 'Kiwi', breed: 'African Grey Parrot', age: '2 years', type: 'bird',
    emoji: '🦜', traits: ['Talks & sings!', 'Very intelligent', 'Social'],
    energy: 4, story: '"Kiwi can mimic voices and even whistle tunes. She loves being the center of attention!"'
  },
  {
    id: 6, name: 'Mochi', breed: 'Scottish Fold', age: '1 year', type: 'cat',
    emoji: '😸', traits: ['Round & cute', 'Quiet & calm', 'Loves naps'],
    energy: 1, story: '"Mochi is the calmest cat. She loves sunny windowsills, warm blankets, and gentle scratches."'
  },
  {
    id: 7, name: 'Rocky', breed: 'German Shepherd', age: '4 years', type: 'dog',
    emoji: '🐺', traits: ['Very loyal', 'Protective', 'Trained'],
    energy: 5, story: '"Rocky is fully trained and fiercely loyal. He needs an experienced owner who appreciates his intelligence."'
  },
  {
    id: 8, name: 'Peanut', breed: 'Mini Rex Rabbit', age: '6 months', type: 'rabbit',
    emoji: '🐇', traits: ['Tiny & sweet', 'Loves to hop', 'Cuddly'],
    energy: 3, story: '"Peanut is tiny but full of energy! She zooms around and then curls up for long naps."'
  }
];

// === RENDER PET CARDS ===
const petsGrid = document.getElementById('petsGrid');
let favorites = JSON.parse(sessionStorage.getItem('favorites') || '[]');

function renderPets(filter = 'all') {
  if (!petsGrid) return;
  petsGrid.innerHTML = '';
  const filtered = filter === 'all' ? pets : pets.filter(p => p.type === filter);
  filtered.forEach((pet, i) => {
    const card = document.createElement('div');
    card.className = 'pet-card scroll-reveal';
    card.style.transitionDelay = (i * 0.1) + 's';
    card.dataset.type = pet.type;
    const isFav = favorites.includes(pet.id);
    const energyDots = Array.from({length: 5}, (_, j) =>
      `<span class="energy-dot ${j < pet.energy ? 'filled' : ''}"></span>`
    ).join('');
    card.innerHTML = `
      <div class="pet-card-img">
        ${pet.emoji}
        <button class="pet-fav-btn ${isFav ? 'active' : ''}" data-id="${pet.id}" title="Save to favorites">
          ${isFav ? '❤️' : '🤍'}
        </button>
        <span class="pet-age-badge">🎂 ${pet.age}</span>
      </div>
      <div class="pet-card-body">
        <div class="pet-name">${pet.name}</div>
        <div class="pet-breed">${pet.breed}</div>
        <div class="pet-traits">
          ${pet.traits.map(t => `<span class="trait">${t}</span>`).join('')}
        </div>
        <div class="pet-card-footer">
          <div class="pet-energy">
            <span>Energy:</span>
            <div class="energy-bar">${energyDots}</div>
          </div>
          <button class="adopt-btn" data-id="${pet.id}">❤️ Adopt</button>
        </div>
      </div>
    `;
    petsGrid.appendChild(card);
    setTimeout(() => card.classList.add('revealed'), 100 + i * 80);
  });

  // Fav buttons
  petsGrid.querySelectorAll('.pet-fav-btn').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();
      const id = parseInt(btn.dataset.id);
      if (favorites.includes(id)) {
        favorites = favorites.filter(f => f !== id);
        btn.textContent = '🤍';
        btn.classList.remove('active');
        showToast('Removed from favorites', '');
      } else {
        favorites.push(id);
        btn.textContent = '❤️';
        btn.classList.add('active');
        showToast('💛 Added to favorites!', 'success');
      }
      sessionStorage.setItem('favorites', JSON.stringify(favorites));
    });
  });

  // Adopt buttons
  petsGrid.querySelectorAll('.adopt-btn').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();
      const pet = pets.find(p => p.id === parseInt(btn.dataset.id));
      openModal(pet);
    });
  });

  // Card click
  petsGrid.querySelectorAll('.pet-card').forEach(card => {
    card.addEventListener('click', () => {
      const adoptBtn = card.querySelector('.adopt-btn');
      if (adoptBtn) adoptBtn.click();
    });
  });
}

// === FILTER TABS ===
document.querySelectorAll('.filter-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    renderPets(tab.dataset.filter);
  });
});

// === MODAL ===
const adoptModal = document.getElementById('adoptModal');
const modalClose = document.getElementById('modalClose');

function openModal(pet) {
  if (!adoptModal || !pet) return;
  document.getElementById('modalEmoji').textContent = pet.emoji;
  document.getElementById('modalPetName').textContent = pet.name;
  document.getElementById('modalPetBreed').textContent = `${pet.breed} · ${pet.age}`;
  document.getElementById('modalTraits').innerHTML = pet.traits.map(t => `<span class="trait">${t}</span>`).join('');
  document.getElementById('modalStory').textContent = pet.story;
  adoptModal.classList.add('active');
  document.body.style.overflow = 'hidden';
}

if (modalClose) {
  modalClose.addEventListener('click', closeModal);
}
if (adoptModal) {
  adoptModal.addEventListener('click', e => {
    if (e.target === adoptModal) closeModal();
  });
}
function closeModal() {
  if (adoptModal) adoptModal.classList.remove('active');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') closeModal();
});

// === SCROLL REVEAL ===
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('revealed');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.1 });

function initScrollReveal() {
  document.querySelectorAll('.service-card, .story-card, .section-header, .cta-box, .filter-tabs').forEach(el => {
    el.classList.add('scroll-reveal');
    revealObserver.observe(el);
  });
}

// === TOAST NOTIFICATION ===
function showToast(message, type = '') {
  let toast = document.querySelector('.toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.className = 'toast';
    document.body.appendChild(toast);
  }
  toast.className = `toast ${type}`;
  toast.innerHTML = `${type === 'success' ? '✅' : type === 'error' ? '❌' : '🐾'} ${message}`;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 3000);
}

// === SMOOTH NAV SCROLL ===
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth' });
      if (navLinks) navLinks.classList.remove('open');
    }
  });
});

// === SERVICE CARD TILT ===
document.querySelectorAll('[data-tilt]').forEach(card => {
  card.addEventListener('mousemove', e => {
    const rect = card.getBoundingClientRect();
    const x = (e.clientX - rect.left) / rect.width - 0.5;
    const y = (e.clientY - rect.top) / rect.height - 0.5;
    card.style.transform = `translateY(-6px) rotateY(${x * 8}deg) rotateX(${-y * 8}deg)`;
  });
  card.addEventListener('mouseleave', () => {
    card.style.transform = '';
  });
});

// === INIT ===
renderPets('all');
initScrollReveal();
