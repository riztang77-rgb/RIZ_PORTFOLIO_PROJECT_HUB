"use strict";

/* ========================================
   DATA BIDANG KEMAMPUAN
======================================== */

const bidang = [
  {
    nama: "Full-Stack Development",
    nilai: 70,
    deskripsi:
      "Mengembangkan website dari sisi tampilan hingga server dan database.",

    pekerjaan:
      "Membuat halaman website, fitur login, dashboard, pengelolaan data, API, menghubungkan frontend dengan backend, serta mengelola database.",

    perusahaan:
      "Full-Stack Developer, Web Developer, Junior Web Developer.",

    teknologi: {
      bahasa: ["HTML", "CSS", "JavaScript", "PHP", "SQL"],
      framework: ["Laravel", "Bootstrap", "Tailwind CSS"],
      database: ["MySQL"],
      software: ["Visual Studio Code", "Laragon", "phpMyAdmin"],
      tools: ["Git", "GitHub", "Postman", "Figma"]
    }
  },

  {
    nama: "Data Analytics",
    nilai: 69,
    deskripsi:
      "Mengubah data menjadi informasi yang berguna untuk membantu pengambilan keputusan.",

    pekerjaan:
      "Mengumpulkan data, membersihkan data, mengolah data, mencari pola, membuat laporan, dan menyajikan hasil analisis dalam bentuk visualisasi.",

    perusahaan:
      "Data Analyst, Junior Data Analyst, Business Intelligence Analyst.",

    teknologi: {
      bahasa: ["Python", "SQL"],
      framework: ["Pandas", "NumPy", "Matplotlib", "Seaborn"],
      database: ["MySQL", "PostgreSQL"],
      software: ["Microsoft Excel", "Power BI"],
      tools: ["Jupyter Notebook", "Google Colab"]
    }
  },

  {
    nama: "Software Engineering",
    nilai: 88,
    deskripsi:
      "Merancang, membangun, menguji, dan memperbaiki perangkat lunak.",

    pekerjaan:
      "Membuat fitur aplikasi, memperbaiki bug, menulis kode terstruktur, menguji program, mengelola database, dan memelihara aplikasi.",

    perusahaan:
      "Software Engineer, Junior Software Developer, Application Developer.",

    teknologi: {
      bahasa: ["PHP", "JavaScript", "Python", "Java", "C#"],
      framework: ["Laravel", "Node.js", "Spring Boot", ".NET"],
      database: ["MySQL", "PostgreSQL"],
      software: ["Visual Studio Code", "Visual Studio"],
      tools: ["Git", "GitHub", "Docker", "Postman"]
    }
  },

  {
    nama: "Agentic AI",
    nilai: 50,
    deskripsi:
      "Mempelajari AI yang dapat menjalankan tugas bertahap dengan bantuan alat dan alur kerja.",

    pekerjaan:
      "Menghubungkan AI dengan API, menyusun alur otomasi, menguji respons AI, mengintegrasikan berbagai layanan, dan membuat sistem pendukung pekerjaan.",

    perusahaan:
      "AI Engineer, AI Automation Developer, AI Application Developer.",

    teknologi: {
      bahasa: ["Python", "JavaScript"],
      framework: ["LangChain", "LangGraph"],
      database: ["Vector Database", "PostgreSQL"],
      software: ["Visual Studio Code", "Google Colab"],
      tools: ["OpenAI API", "Gemini API", "n8n", "GitHub", "Postman", "Ollama"]
    }
  }
];


/* ========================================
   DATA BAHASA & TEKNOLOGI
======================================== */

const keahlian = [
  {
    grup: "Frontend",
    deskripsi: "Teknologi untuk membangun tampilan website.",
    items: ["HTML", "CSS", "JavaScript"]
  },

  {
    grup: "Backend & Database",
    deskripsi: "Teknologi untuk mengelola server dan penyimpanan data.",
    items: ["PHP", "Laravel", "MySQL"]
  },

  {
    grup: "Tools & Desain",
    deskripsi: "Tools untuk pengembangan, kolaborasi, dan desain.",
    items: ["Git & GitHub", "Figma / UI UX", "Python"]
  }
];


/* ========================================
   DATA PROJECT
   Isi demo dengan URL website asli.
   Isi repo dengan URL GitHub project.
======================================== */

const projects = [
  {
    id: "01",
    type: "website",
    nama: "Pelita Berbagi",
    kategori: "WEBSITE SOSIAL",
    inisial: "PB",
    warna: "#263a31",

    ringkas:
      "Website bertema kegiatan sosial dan berbagi.",

    fungsi:
      "Menyampaikan informasi kegiatan sosial dan memperkenalkan tujuan program berbagi.",

    belajar:
      "Mempelajari penyusunan halaman, komposisi konten, dan penyajian informasi yang mudah dipahami.",

    teknologi: ["HTML", "CSS", "JavaScript"],

    gambar: "",
    demo: "",
    repo: ""
  },

  {
    id: "02",
    type: "website",
    nama: "Wanderly Travel",
    kategori: "WEBSITE PERJALANAN",
    inisial: "W",
    warna: "#24364d",

    ringkas:
      "Website bertema perjalanan dan destinasi wisata.",

    fungsi:
      "Menyajikan informasi perjalanan dengan tampilan yang mendukung tema eksplorasi.",

    belajar:
      "Mempelajari tata letak halaman dan pengalaman pengguna saat menjelajahi informasi destinasi.",

    teknologi: ["HTML", "CSS", "JavaScript"],

    gambar: "",
    demo: "",
    repo: ""
  },

  {
    id: "03",
    type: "website",
    nama: "Nexora",
    kategori: "MARKETPLACE",
    inisial: "N",
    warna: "#2c293e",

    ringkas:
      "Project marketplace elektronik dan gadget menggunakan Laravel.",

    fungsi:
      "Mengembangkan konsep marketplace untuk produk elektronik dan gadget.",

    belajar:
      "Mempelajari backend Laravel dan database MySQL. Project masih dalam proses pengembangan.",

    teknologi: ["Laravel", "PHP", "MySQL"],

    gambar: "",
    demo: "",
    repo: ""
  },

  {
    id: "04",
    type: "ai",
    nama: "AI Chat Workspace",
    kategori: "PROJECT AI",
    inisial: "AI",
    warna: "#19394a",

    ringkas:
      "Project berbasis AI untuk membantu interaksi dan pekerjaan digital.",

    fungsi:
      "Menggunakan kecerdasan buatan untuk membantu pengguna berinteraksi dengan informasi dan mendukung pekerjaan digital.",

    belajar:
      "Mempelajari konsep antarmuka AI dan bagaimana interaksi pengguna dirancang.",

    teknologi: ["AI", "JavaScript", "Web"],

    gambar: "",
    demo: "",
    repo: ""
  },

  {
    id: "05",
    type: "design",
    nama: "Koleksi Logo",
    kategori: "IDENTITAS VISUAL",
    inisial: "L",
    warna: "#30243b",

    ringkas:
      "Kumpulan eksplorasi logo dan monogram.",

    fungsi:
      "Membangun identitas visual melalui bentuk huruf, simbol, dan komposisi sederhana.",

    belajar:
      "Mempelajari makna logo, pemilihan bentuk, warna, dan keterbacaan identitas.",

    teknologi: ["Logo", "Branding", "Desain"],

    gambar: "",
    demo: "",
    repo: ""
  },

  {
    id: "06",
    type: "design",
    nama: "Koleksi Poster",
    kategori: "DESAIN POSTER",
    inisial: "P",
    warna: "#3a3021",

    ringkas:
      "Kumpulan poster produk dengan pendekatan visual modern.",

    fungsi:
      "Menyampaikan pesan produk melalui tipografi, komposisi, warna, dan ruang visual.",

    belajar:
      "Mempelajari hierarki informasi, penempatan produk, dan keseimbangan komposisi.",

    teknologi: ["Poster", "Desain Produk", "Visual"],

    gambar: "",
    demo: "",
    repo: ""
  },

  {
    id: "07",
    type: "certificate",
    nama: "Sertifikat Dicoding",
    kategori: "SERTIFIKAT PEMBELAJARAN",
    inisial: "DC",
    warna: "#1c3444",

    ringkas:
      "Sertifikat pembelajaran programming.",

    fungsi:
      "Menunjukkan materi yang telah dipelajari dan diselesaikan melalui platform pembelajaran.",

    belajar:
      "Isi nama kelas dan keterampilan yang tercantum pada sertifikat aslimu.",

    teknologi: ["Pembelajaran", "Programming"],

    // Ganti dengan lokasi foto sertifikat milikmu.
    gambar: "assets/sertifikat-dicoding.jpg",

    demo: "",
    repo: ""
  }
];


/* ========================================
   HELPER
======================================== */

const $ = (selector) => document.querySelector(selector);

const $$ = (selector) => document.querySelectorAll(selector);


/* ========================================
   RENDER BIDANG KEMAMPUAN
======================================== */

function renderSkills() {
  const focusGrid = $("#focusGrid");

  focusGrid.innerHTML = bidang.map((item, index) => `
    <article
      class="focus-card reveal"
      data-skill="${index}"
      tabindex="0"
      role="button"
      aria-label="Lihat detail ${item.nama}"
    >

      <div class="focus-card-top">
        <h3>${item.nama}</h3>
        <span class="focus-percent">${item.nilai}%</span>
      </div>

      <p>${item.deskripsi}</p>

      <div class="focus-track">
        <div
          class="focus-fill"
          data-value="${item.nilai}"
        ></div>
      </div>

      <div class="focus-open">
        <span>Lihat detail bidang</span>
        <span>↗</span>
      </div>

    </article>
  `).join("");

  const skillGroups = $("#skillGroups");

  skillGroups.innerHTML = keahlian.map((group) => `
    <article class="skill-group reveal">

      <h3>${group.grup}</h3>

      <p>${group.deskripsi}</p>

      <div class="tags">
        ${group.items.map(item => `
          <span>${item}</span>
        `).join("")}
      </div>

    </article>
  `).join("");
}


/* ========================================
   MODAL DETAIL KEAHLIAN
======================================== */

function openSkill(index) {
  const item = bidang[index];

  if (!item) return;

  $("#skillModalCategory").textContent =
    "DETAIL BIDANG KEAHLIAN";

  $("#skillModalTitle").textContent = item.nama;
  $("#skillModalPercent").textContent = `${item.nilai}%`;
  $("#skillModalDescription").textContent = item.deskripsi;
  $("#skillModalWork").textContent = item.pekerjaan;
  $("#skillModalCareer").textContent = item.perusahaan;

  const technologyContainer = $("#skillModalTechnology");

  const labels = {
    bahasa: "Bahasa Pemrograman",
    framework: "Framework & Library",
    database: "Database",
    software: "Software",
    tools: "Tools & Layanan"
  };

  technologyContainer.innerHTML = Object.entries(item.teknologi)
    .map(([key, values]) => `
      <div class="technology-box">
        <h4>${labels[key]}</h4>
        <p>${values.join(" · ")}</p>
      </div>
    `)
    .join("");

  $("#skillModal").classList.add("open");
  $("#skillModal").setAttribute("aria-hidden", "false");

  document.body.classList.add("modal-open");
}

function closeSkill() {
  $("#skillModal").classList.remove("open");
  $("#skillModal").setAttribute("aria-hidden", "true");

  document.body.classList.remove("modal-open");
}

function setupSkillCards() {
  $("#focusGrid").addEventListener("click", (event) => {
    const card = event.target.closest("[data-skill]");

    if (!card) return;

    openSkill(Number(card.dataset.skill));
  });

  $("#focusGrid").addEventListener("keydown", (event) => {
    const card = event.target.closest("[data-skill]");

    if (!card) return;

    if (event.key === "Enter" || event.key === " ") {
      event.preventDefault();
      openSkill(Number(card.dataset.skill));
    }
  });

  $("#skillModalClose").addEventListener("click", closeSkill);

  $$("[data-close-skill]").forEach(element => {
    element.addEventListener("click", closeSkill);
  });
}


/* ========================================
   JUMLAH KARYA
======================================== */

function updateCounts() {
  const websiteCount = projects.filter(
    project => project.type === "website"
  ).length;

  const designCount = projects.filter(
    project => project.type === "design"
  ).length;

  const certificateCount = projects.filter(
    project => project.type === "certificate"
  ).length;

  $("#websiteCount").textContent =
    String(websiteCount).padStart(2, "0");

  $("#designCount").textContent =
    String(designCount).padStart(2, "0");

  $("#certificateCount").textContent =
    String(certificateCount).padStart(2, "0");

  $("#projectCount").textContent =
    String(projects.length).padStart(2, "0");
}


/* ========================================
   RENDER PROJECT
======================================== */

function renderProjects(type = "website") {
  const projectList = $("#projectList");

  const filteredProjects = projects.filter(
    project => project.type === type
  );

  if (filteredProjects.length === 0) {
    projectList.innerHTML = `
      <div class="empty-project">
        <p>Belum ada karya pada kategori ini.</p>
      </div>
    `;

    return;
  }

  projectList.innerHTML = filteredProjects.map((project) => {
    const projectImage = project.gambar
      ? `
        ${
          project.type === "certificate"
            ? `
              <button
                class="certificate-image-button"
                type="button"
                data-certificate-image="${project.id}"
                aria-label="Perbesar ${project.nama}"
              >
                <img src="${project.gambar}" alt="${project.nama}">
                <span class="certificate-zoom">⌕</span>
              </button>
            `
            : `
              <img src="${project.gambar}" alt="${project.nama}">
            `
        }
      `
      : `<span class="project-mark">${project.inisial}</span>`;

    const directLink = project.demo
      ? `
        <a
          href="${project.demo}"
          target="_blank"
          rel="noopener noreferrer"
        >
          Buka website ↗
        </a>
      `
      : `
        <span class="project-link-disabled">
          Link belum ditambahkan
        </span>
      `;

    return `
      <article class="project reveal">

        <div
          class="project-art"
          style="
            --art-color: ${project.warna};
            --art-glow: ${project.warna};
          "
        >
          <small>${project.id} / ${project.kategori}</small>

          ${projectImage}
        </div>

        <div class="project-content">

          <span class="project-meta">${project.kategori}</span>

          <h3>${project.nama}</h3>

          <p>${project.ringkas}</p>

          <p class="project-purpose">${project.fungsi}</p>

          <div class="tags">
            ${project.teknologi.map(tech => `
              <span>${tech}</span>
            `).join("")}
          </div>

          <div class="project-actions">
            <button
              type="button"
              data-project="${project.id}"
            >
              Lihat detail ↗
            </button>

            ${directLink}
          </div>

        </div>

      </article>
    `;
  }).join("");

  observeReveals();
}


/* ========================================
   DETAIL PROJECT
======================================== */

function openProject(projectId) {
  const project = projects.find(
    item => item.id === projectId
  );

  if (!project) return;

  $("#modalCategory").textContent = project.kategori;
  $("#modalTitle").textContent = project.nama;
  $("#modalDescription").textContent = project.ringkas;
  $("#modalPurpose").textContent = project.fungsi;
  $("#modalLearning").textContent = project.belajar;

  $("#modalTags").innerHTML = project.teknologi.map(tech => `
    <span>${tech}</span>
  `).join("");

  const demoLink = $("#modalDemo");
  const repoLink = $("#modalRepo");

  demoLink.href = project.demo || "#";
  repoLink.href = project.repo || "#";

  demoLink.style.display = project.demo ? "inline-flex" : "none";
  repoLink.style.display = project.repo ? "inline-flex" : "none";

  $("#projectModal").classList.add("open");
  $("#projectModal").setAttribute("aria-hidden", "false");

  document.body.classList.add("modal-open");
}

function closeProject() {
  $("#projectModal").classList.remove("open");
  $("#projectModal").setAttribute("aria-hidden", "true");

  document.body.classList.remove("modal-open");
}


/* ========================================
   TAB KATEGORI PROJECT
======================================== */

function setupProjectTabs() {
  const tabs = $$("[data-project-type]");

  tabs.forEach((button) => {
    button.addEventListener("click", () => {
      tabs.forEach(tab => tab.classList.remove("active"));

      button.classList.add("active");

      renderProjects(button.dataset.projectType);
    });
  });
}


/* ========================================
   LIGHTBOX SERTIFIKAT
======================================== */

function openCertificate(projectId) {
  const project = projects.find(
    item => item.id === projectId
  );

  if (!project || !project.gambar) return;

  $("#lightboxImage").src = project.gambar;
  $("#lightboxCaption").textContent = project.nama;

  $("#certificateLightbox").classList.add("open");
  $("#certificateLightbox").setAttribute("aria-hidden", "false");

  document.body.classList.add("modal-open");
}

function closeCertificate() {
  $("#certificateLightbox").classList.remove("open");
  $("#certificateLightbox").setAttribute("aria-hidden", "true");

  document.body.classList.remove("modal-open");
}

function setupCertificateLightbox() {
  $("#projectList").addEventListener("click", (event) => {
    const button = event.target.closest("[data-certificate-image]");

    if (!button) return;

    openCertificate(button.dataset.certificateImage);
  });

  $("#lightboxClose").addEventListener("click", closeCertificate);

  $$("[data-close-lightbox]").forEach(element => {
    element.addEventListener("click", closeCertificate);
  });
}


/* ========================================
   NAVIGASI PONSEL
======================================== */

function setupMobileMenu() {
  const menuToggle = $("#menuToggle");
  const navLinks = $("#navLinks");

  menuToggle.addEventListener("click", () => {
    const isOpen = navLinks.classList.toggle("open");

    menuToggle.setAttribute("aria-expanded", String(isOpen));
  });

  navLinks.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      navLinks.classList.remove("open");
      menuToggle.setAttribute("aria-expanded", "false");
    });
  });
}


/* ========================================
   ANIMASI SCROLL
======================================== */

let revealObserver;

function observeReveals() {
  if (!("IntersectionObserver" in window)) {
    $$(".reveal").forEach(element => {
      element.classList.add("show");
    });

    return;
  }

  if (revealObserver) {
    revealObserver.disconnect();
  }

  revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("show");
          revealObserver.unobserve(entry.target);
        }
      });
    },
    {
      threshold: 0.12
    }
  );

  $$(".reveal").forEach((element) => {
    if (!element.classList.contains("show")) {
      revealObserver.observe(element);
    }
  });
}


/* ========================================
   ANIMASI BAR KEMAMPUAN
======================================== */

function animateSkillBars() {
  const bars = $$(".skill-fill, .focus-fill");

  if (!("IntersectionObserver" in window)) {
    bars.forEach(bar => {
      bar.style.width = `${bar.dataset.value}%`;
    });

    return;
  }

  const barObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const bar = entry.target;

          bar.style.width = `${bar.dataset.value}%`;

          barObserver.unobserve(bar);
        }
      });
    },
    {
      threshold: 0.2
    }
  );

  bars.forEach(bar => barObserver.observe(bar));
}


/* ========================================
   NAVIGASI AKTIF SAAT SCROLL
======================================== */

function setupActiveNavigation() {
  const sections = $$("main section[id]");
  const navItems = $$(".nav-links a");

  if (!("IntersectionObserver" in window)) {
    return;
  }

  const sectionObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          navItems.forEach(link => {
            link.classList.remove("active");

            if (
              link.getAttribute("href") ===
              `#${entry.target.id}`
            ) {
              link.classList.add("active");
            }
          });
        }
      });
    },
    {
      rootMargin: "-35% 0px -55% 0px"
    }
  );

  sections.forEach(section => {
    sectionObserver.observe(section);
  });
}


/* ========================================
   EVENT MODAL
======================================== */

function setupModal() {
  $("#projectList").addEventListener("click", (event) => {
    const button = event.target.closest("[data-project]");

    if (!button) return;

    openProject(button.dataset.project);
  });

  $("#modalClose").addEventListener("click", closeProject);

  $$("[data-close-modal]").forEach(element => {
    element.addEventListener("click", closeProject);
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      closeProject();
      closeSkill();
      closeCertificate();
    }
  });
}


/* ========================================
   TAHUN FOOTER
======================================== */

function setCurrentYear() {
  $("#currentYear").textContent = new Date().getFullYear();
}


/* ========================================
   JALANKAN SEMUA FITUR
======================================== */

function initPortfolio() {
  renderSkills();
  updateCounts();

  renderProjects("website");

  setupSkillCards();
  setupProjectTabs();
  setupMobileMenu();
  setupModal();
  setupCertificateLightbox();

  observeReveals();
  animateSkillBars();
  setupActiveNavigation();

  setCurrentYear();
}

document.addEventListener("DOMContentLoaded", initPortfolio);