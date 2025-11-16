
document.addEventListener("DOMContentLoaded", () => {
  // ============================
  // ✅ Initialisation des animations (AOS)
  // ============================
  AOS.init({ duration: 900, once: true });

  // ============================
  // 🎨 Personnalisation du site (couleurs, logo, titres)
  // ============================
  function setBranding({ primary, accent, logoHtml, siteTitle, siteSub }) {
    if (primary) document.documentElement.style.setProperty("--primary", primary);
    if (accent) document.documentElement.style.setProperty("--accent", accent);
    if (logoHtml) document.getElementById("logoSvg").innerHTML = logoHtml;
    if (siteTitle) document.querySelector(".site-title").textContent = siteTitle;
    if (siteSub) document.querySelector(".site-sub").textContent = siteSub;
  }
  window.setBranding = setBranding;

  // Exemple :
  // setBranding({
  //   primary: "#0b6f6f",
  //   accent: "#f59e0b",
  //   logoHtml: '<img src="/assets/logo.png" style="height:36px">',
  //   siteTitle: "Lycée Exemple",
  //   siteSub: "Valeurs & Avenir"
  // });

  // ============================
  // 🍔 Menu hamburger
  // ============================
  const menuBtn = document.getElementById("menuBtn");
  const drawer = document.getElementById("drawer");

  menuBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    drawer.classList.toggle("open");
    drawer.setAttribute("aria-hidden", !drawer.classList.contains("open"));
  });

  document.addEventListener("click", (e) => {
    if (!drawer.contains(e.target) && !menuBtn.contains(e.target)) {
      drawer.classList.remove("open");
    }
  });

  // ============================
  // 📰 Section Actualités & Agenda
  // ============================
  const newsData = [
    {
      id: 1,
      title: "Nouveaux ateliers robotique",
      date: "2025-11-10",
      excerpt: "Lancement d'un cycle d'ateliers avec concours interne pour promouvoir l'innovation.",
      img: "https://images.unsplash.com/photo-1518779578993-ec3579fee39f?auto=format&fit=crop&w=800&q=80",
      category: "innovation",
      link: "#"
    },
    {
      id: 2,
      title: "Expo arts & culture",
      date: "2025-12-20",
      excerpt: "Exposition des créations des élèves dans le hall principal.",
      img: "https://images.unsplash.com/photo-1511763368359-5e0f9f5b6c9b?auto=format&fit=crop&w=800&q=80",
      category: "arts",
      link: "#"
    },
    {
      id: 3,
      title: "Match inter-lycées",
      date: "2025-10-28",
      excerpt: "Nos équipes participent aux rencontres régionales.",
      img: "https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&w=800&q=80",
      category: "sport",
      link: "#"
    }
  ];

  function renderNews() {
    const container = document.getElementById("newsContainer");
    if (!container) return;

    container.innerHTML = "";
    const left = document.createElement("div");
    const right = document.createElement("aside");

    newsData.forEach((item) => {
      const card = document.createElement("div");
      card.className = "card";
      card.style.marginBottom = "12px";
      card.innerHTML = `
        <div style="display:flex;gap:12px;align-items:flex-start">
          <img src="${item.img}" style="width:160px;height:100px;object-fit:cover;border-radius:8px">
          <div style="padding:6px">
            <h4 style="margin:0 0 6px">${item.title}</h4>
            <p class="muted">${item.excerpt}</p>
            <a href="${item.link}" style="font-weight:700;color:var(--primary)">Lire →</a>
          </div>
        </div>`;
      left.appendChild(card);
    });

    const asideCard = document.createElement("div");
    asideCard.className = "card";
    asideCard.innerHTML = `
      <div style="padding:12px">
        <h4>Agenda</h4>
        <ul class="muted">
          ${newsData
            .map(
              (n) => `<li><strong>${new Date(n.date).toLocaleDateString()}</strong> — ${n.title}</li>`
            )
            .join("")}
        </ul>
      </div>`;
    right.appendChild(asideCard);

    container.appendChild(left);
    container.appendChild(right);
  }
  renderNews();

  // ============================
  // 🖼️ Galerie / Carousel
  // ============================
  const galleryData = [
    { id: 1, cat: "sport", img: "https://images.unsplash.com/photo-1521412644187-c49fa049e84d?auto=format&fit=crop&w=1400&q=80" },
    { id: 2, cat: "arts", img: "https://images.unsplash.com/photo-1511763368359-5e0f9f5b6c9b?auto=format&fit=crop&w=1400&q=80" },
    { id: 3, cat: "labo", img: "https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1400&q=80" },
    { id: 4, cat: "sport", img: "https://images.unsplash.com/photo-1518600506278-4e8ef466b810?auto=format&fit=crop&w=1400&q=80" },
    { id: 5, cat: "arts", img: "https://images.unsplash.com/photo-1509099836639-18ba6b1f3c4f?auto=format&fit=crop&w=1400&q=80" },
    { id: 6, cat: "labo", img: "https://images.unsplash.com/photo-1581092795365-1b0f2f0f8d78?auto=format&fit=crop&w=1400&q=80" }
  ];

  const slidesEl = document.getElementById("slides");
  if (slidesEl) {
    let currentFilter = "all";
    let filtered = [...galleryData];
    let idx = 0;

    function renderCarousel() {
      slidesEl.innerHTML = "";
      filtered.forEach((item) => {
        const s = document.createElement("div");
        s.className = "slide";
        s.innerHTML = `<img src="${item.img}" alt="gal" data-id="${item.id}">`;
        slidesEl.appendChild(s);
      });
      idx = 0;
      updateSlides();
    }

    function updateSlides() {
      const offset = -idx * slidesEl.clientWidth;
      slidesEl.style.transform = `translateX(${offset}px)`;
    }

    renderCarousel();
    window.addEventListener("resize", updateSlides);

    document.getElementById("prev")?.addEventListener("click", () => {
      if (filtered.length === 0) return;
      idx = (idx - 1 + filtered.length) % filtered.length;
      updateSlides();
    });

    document.getElementById("next")?.addEventListener("click", () => {
      if (filtered.length === 0) return;
      idx = (idx + 1) % filtered.length;
      updateSlides();
    });

    document.querySelectorAll(".filter-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        document.querySelectorAll(".filter-btn").forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        currentFilter = btn.dataset.filter;
        filtered = currentFilter === "all" ? [...galleryData] : galleryData.filter((g) => g.cat === currentFilter);
        renderCarousel();
      });
    });

    slidesEl.addEventListener("click", (e) => {
      const img = e.target.closest("img");
      if (img) openLightbox(img.src);
    });
  }

  // ============================
  // 🪟 Lightbox
  // ============================
  const lightbox = document.getElementById("lightbox");
  const lbImg = lightbox?.querySelector("img");
  function openLightbox(src) {
    if (lbImg) lbImg.src = src;
    lightbox.classList.add("open");
    lightbox.setAttribute("aria-hidden", "false");
  }
  lightbox?.addEventListener("click", () => {
    lightbox.classList.remove("open");
    lightbox.setAttribute("aria-hidden", "true");
  });
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") lightbox?.classList.remove("open");
  });

  // ============================
  // 🔢 Compteur animé
  // ============================
  const counters = document.querySelectorAll(".counter");
  function animateCounter(el) {
    const target = +el.getAttribute("data-target");
    let count = 0;
    const step = Math.ceil(target / 100);
    const interval = setInterval(() => {
      count += step;
      if (count >= target) {
        el.textContent = target;
        clearInterval(interval);
      } else {
        el.textContent = count;
      }
    }, 15);
  }

  function isInViewport(el) {
    const rect = el.getBoundingClientRect();
    return rect.top < window.innerHeight && rect.bottom >= 0;
  }

  function checkCounters() {
    counters.forEach((c) => {
      if (isInViewport(c) && !c.classList.contains("animated")) {
        animateCounter(c);
        c.classList.add("animated");
      }
    });
  }

  window.addEventListener("scroll", checkCounters);
  window.addEventListener("load", checkCounters);

  // ============================
  const heroImages = [
        'ec1.jpg', 
        'ec2.jpg', 
        'ec3.jpg',
        'ec4.jpg', 
        'ec5.jpg',
        'enf.jpg'  
];

let current = 0;
const heroDiv = document.getElementById('heroImage');

function changeHeroImage() {
  heroDiv.style.backgroundImage = `url('${heroImages[current]}')`;
  current = (current + 1) % heroImages.length;
}

// Initialisation
changeHeroImage();
// Changement automatique toutes les 5 secondes
setInterval(changeHeroImage, 5000);

  // ============================
  // 🏫 Slider "Notre École"
  // ============================
  const slidesEcole = document.querySelector(".slides-ecole");
  let ecoleIndex = 0;
  if (slidesEcole) {
    setInterval(() => {
      ecoleIndex = (ecoleIndex + 1) % 3;
      slidesEcole.style.transform = `translateX(-${ecoleIndex * 100}%)`;
    }, 4000);
  }
});
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  modal.classList.add('active');

  // Fermer au clic en dehors
  setTimeout(() => {
    document.addEventListener('click', outsideClickListener);
  }, 0);

  function outsideClickListener(event) {
    if (!modal.querySelector('.form-content').contains(event.target) &&
        !event.target.classList.contains('main-btn')) {
      closeModal(modalId);
      document.removeEventListener('click', outsideClickListener);
    }
  }
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  modal.classList.remove('active');
}