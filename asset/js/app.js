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
      "Membuat halaman website, fitur login, pengelolaan data, API, dan menghubungkan frontend dengan backend.",

    perusahaan:
      "Full-Stack Developer, Web Developer",

    tools:
      "HTML, CSS, JavaScript, PHP, Laravel, MySQL"
  },

  {
    nama: "Data Analytics",
    nilai: 69,

    deskripsi:
      "Mengubah data menjadi informasi yang berguna untuk membantu pengambilan keputusan.",

    pekerjaan:
      "Membersihkan data, mengolah data, mencari pola, membuat laporan, dan menyajikan visualisasi data.",

    perusahaan:
      "Data Analyst, Junior Data Analyst",

    tools:
      "SQL, Python, Spreadsheet, Visualisasi Data"
  },

  {
    nama: "Software Engineering",
    nilai: 88,

    deskripsi:
      "Merancang, membangun, menguji, dan memperbaiki perangkat lunak.",

    pekerjaan:
      "Membuat fitur aplikasi, memperbaiki bug, menulis kode terstruktur, menguji program, dan memelihara aplikasi.",

    perusahaan:
      "Software Engineer, Junior Software Developer",

    tools:
      "PHP, JavaScript, Laravel, MySQL, Git"
  },

  {
    nama: "Agentic AI",
    nilai: 50,

    deskripsi:
      "Mempelajari AI yang dapat menjalankan tugas bertahap dengan bantuan alat dan alur kerja.",

    pekerjaan:
      "Menghubungkan AI dengan API, menyusun alur otomasi, menguji respons AI, dan membuat sistem pendukung pekerjaan.",

    perusahaan:
      "AI Engineer, AI Automation Developer",

    tools:
      "Python, API AI, Prompt Engineering, Otomasi"
  }
];


/* ========================================
   DATA BAHASA & TEKNOLOGI
======================================== */

const keahlian = [
  {
    grup: "Frontend",

    items: [
      ["HTML", 85],
      ["CSS", 80],
      ["JavaScript", 70]
    ]
  },

  {
    grup: "Backend & Database",

    items: [
      ["PHP", 75],
      ["Laravel", 65],
      ["MySQL", 70]
    ]
  },

  {
    grup: "Tools & Desain",

    items: [
      ["Git & GitHub", 80],
      ["Figma / UI UX", 65],
      ["Python", 50]
    ]
  }
];


/* ========================================
   DATA PROJECT
   Ganti detail sesuai project asli.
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
      "Ganti dengan nama kelas dan keterampilan yang tercantum pada sertifikat aslimu.",

    teknologi: ["Pembelajaran", "Programming"],

    gambar: "",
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

  focusGrid.innerHTML = bidang.map((item) => `
    <article class="focus-card reveal">

      <div class="focus-card-top">
        <h3>${item.nama}</h3>
        <span class="focus-percent">${item.nilai}%</span>
      </div>

      <p>${item.deskripsi}</p>

      <div class="focus-detail">
        <strong>Yang dikerjakan</strong>
        <p>${item.pekerjaan}</p>
      </div>

      <div class="focus-detail">
        <strong>Bidang pekerjaan di perusahaan</strong>
        <p>${item.perusahaan}</p>
      </div>

      <p class="focus-tools">
        <strong>Teknologi:</strong> ${item.tools}
      </p>

      <div class="focus-track">
        <div class="focus-fill" data-value="${item.nilai}"></div>
      </div>

    </article>
  `).join("");

  const skillGroups = $("#skillGroups");

  skillGroups.innerHTML = keahlian.map((group) => `
    <article class="skill-group reveal">

      <h3>${group.grup}</h3>

      ${group.items.map(([nama, nilai]) => `
        <div class="skill-item">

          <div class="skill-line">
            <strong>${nama}</strong>
            <span>${nilai}%</span>
          </div>

          <div class="skill-track">
            <div class="skill-fill" data-value="${nilai}"></div>
          </div>

        </div>
      `).join("")}

    </article>
  `).join("");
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

  projectList.innerHTML = filteredProjects.map((project) => `
    <article class="project reveal">

      <div
        class="project-art"
        style="--art-color: ${project.warna}"
      >
        <small>${project.id} / ${project.kategori}</small>

        ${
          project.gambar
            ? `<img src="${project.gambar}" alt="${project.nama}">`
            : `<span class="project-mark">${project.inisial}</span>`
        }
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

        <button
          type="button"
          data-project="${project.id}"
        >
          Lihat detail ↗
        </button>

      </div>

    </article>
  `).join("");

  observeReveals();
}


/* ========================================
   DETAIL PROJECT
======================================== */

function openProject(projectId) {
  const project = projects.find(
    item => item.id === projectId
  );

  if (!project) {
    return;
  }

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
   NAVIGASI PONSEL
======================================== */

function setupMobileMenu() {
  const menuToggle = $("#menuToggle");
  const navLinks = $("#navLinks");

  menuToggle.addEventListener("click", () => {
    navLinks.classList.toggle("open");
  });

  navLinks.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      navLinks.classList.remove("open");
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

    if (!button) {
      return;
    }

    openProject(button.dataset.project);
  });

  $("#modalClose").addEventListener("click", closeProject);

  $$("[data-close-modal]").forEach(element => {
    element.addEventListener("click", closeProject);
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      closeProject();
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

  setupProjectTabs();
  setupMobileMenu();
  setupModal();

  observeReveals();
  animateSkillBars();
  setupActiveNavigation();

  setCurrentYear();
}

document.addEventListener("DOMContentLoaded", initPortfolio);