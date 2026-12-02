"use strict";

/* ========================================
   DATA BIDANG KEMAMPUAN
======================================== */
const bidang = [
  {
    nama: "Full-Stack Development",
    nilai: 70,
    deskripsi: "Mengembangkan website dari sisi tampilan hingga server dan database.",
    pekerjaan: "Membangun tampilan website, sistem login, dashboard, API, backend, database, dan menghubungkan seluruh bagian aplikasi.",
    perusahaan: "Full-Stack Developer, Web Developer, Junior Web Developer.",
    teknologi: {
      bahasa: ["HTML", "CSS", "JavaScript", "PHP", "SQL"],
      framework: ["Laravel", "Bootstrap", "Tailwind CSS"],
      database: ["MySQL"],
      software: ["Visual Studio Code", "Laragon", "phpMyAdmin", "WordPress"],
      tools: ["Git", "GitHub", "Postman", "Figma"]
    }
  },
  {
    nama: "Data Analytics",
    nilai: 69,
    deskripsi: "Mengubah data menjadi informasi yang berguna untuk membantu pengambilan keputusan.",
    pekerjaan: "Mengolah data, membuat laporan, membaca pola, menyusun visualisasi, dan menyampaikan informasi berdasarkan data.",
    perusahaan: "Data Analyst, Junior Data Analyst, Business Intelligence Analyst.",
    teknologi: {
      software: ["Microsoft Excel", "Power BI"]
    }
  },
  {
    nama: "Software Engineering",
    nilai: 88,
    deskripsi: "Merancang, membangun, menguji, dan memperbaiki perangkat lunak.",
    pekerjaan: "Merancang struktur aplikasi, menulis kode, membangun fitur, menguji program, memperbaiki bug, dan memelihara perangkat lunak.",
    perusahaan: "Software Engineer, Junior Software Developer, Application Developer.",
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
    deskripsi: "Mempelajari AI yang dapat menjalankan tugas bertahap dengan bantuan alat dan alur kerja.",
    pekerjaan: "Menghubungkan AI dengan API, menyusun alur otomatisasi, mengintegrasikan layanan, dan mengembangkan aplikasi berbasis AI.",
    perusahaan: "AI Engineer, AI Automation Developer, AI Application Developer.",
    teknologi: {
      bahasa: ["Python", "JavaScript"],
      framework: ["LangChain", "LangGraph"],
      database: ["Vector Database", "PostgreSQL"],
      software: ["Visual Studio Code", "Google Colab"],
      tools: ["OpenAI API", "Gemini API", "n8n", "GitHub", "Postman", "Ollama", "Prompt Engineering"]
    }
  }
];


/* ========================================
   DATA PROJECT
======================================== */
const projects = [
  {
    id: "01",
    type: "website",
    nama: "CV Online",
    kategori: "WEBSITE PORTOFOLIO",
    inisial: "CV",
    warna: "#24364d",
    ringkas: "Website pribadi untuk memperkenalkan diri, riwayat pendidikan, dan keahlian secara profesional.", 
    fungsi: "Memudahkan orang lain (seperti HRD) melihat profil dan portofolio kamu hanya lewat satu link.", 
    belajar: "Mempelajari pembuatan halaman profil, struktur informasi, dan desain responsif.",
    teknologi: ["HTML", "CSS", "JavaScript"],
    gambar: "",
    demo: "project-website/cv-online/",
    repo: ""
  },
  {
    id: "02",
    type: "website",
    nama: "Ecommer",
    kategori: "WEBSITE E-COMMERCE",
    inisial: "EC",
    warna: "#19394a",
    ringkas: "Toko online sederhana untuk memajang berbagai produk jualan layaknya toko di internet.",
    fungsi: "Pengunjung bisa melihat daftar produk, harga, dan informasi toko dengan mudah.",
    belajar: "Mempelajari struktur toko online, kartu produk, dan navigasi website.",
    teknologi: ["Website", "E-Commerce"],
    gambar: "",
    demo: "project-website/Ecommer/",
    repo: ""
  },
  {
    id: "03",
    type: "website",
    nama: "Kopi Kenangan Senja",
    kategori: "WEBSITE KAFE",
    inisial: "KS",
    warna: "#493323",
    ringkas: "Website profil kafe yang menampilkan suasana, daftar menu, dan cerita di balik kedai kopi.",
    fungsi: "Membantu calon pengunjung melihat menu dan lokasi sebelum datang ke kafe.",
    belajar: "Mempelajari desain website bisnis kuliner dan penyajian menu.",
    teknologi: ["Website", "UI/UX Design"],
    gambar: "",
    demo: "project-website/Kopi_Kenangan_Senja/",
    repo: ""
  },
  {
    id: "04",
    type: "website",
    nama: "RIZZ Store Formal",
    kategori: "E-COMMERCE",
    inisial: "RF",
    warna: "#19394a",
    ringkas: "Website e-commerce dengan pendekatan desain formal dan profesional.",
    fungsi: "Menampilkan produk dan informasi toko melalui tampilan yang terstruktur.",
    belajar: "Mempelajari desain toko online, navigasi, dan komposisi halaman.",
    teknologi: ["E-Commerce", "HTML", "CSS", "JavaScript"],
    gambar: "",
    demo: "project-website/RIZZ_STORE_ECOMMERCE_FORMAL/",
    repo: ""
  },
  {
    id: "05",
    type: "website",
    nama: "RIZZ Store Modern",
    kategori: "E-COMMERCE",
    inisial: "RM",
    warna: "#24364d",
    ringkas: "Website toko online dengan pendekatan desain modern.",
    fungsi: "Menyajikan produk dan informasi toko melalui pengalaman berbelanja digital.",
    belajar: "Mengeksplorasi desain modern, tata letak produk, dan pengalaman pengguna.",
    teknologi: ["E-Commerce", "UI/UX", "JavaScript"],
    gambar: "",
    demo: "project-website/RIZZ_STORE_ECOMMERCE_MODERN/",
    repo: ""
  },
  {
    id: "06",
    type: "website",
    nama: "Rumah Medis",
    kategori: "WEBSITE KESEHATAN",
    inisial: "RM",
    warna: "#1c3444",
    ringkas: "Website bertema layanan dan informasi kesehatan.",
    fungsi: "Menyediakan informasi kesehatan dan layanan yang berkaitan dengan kebutuhan pengguna.",
    belajar: "Mempelajari penyajian informasi kesehatan dan desain website layanan.",
    teknologi: ["Website", "UI/UX"],
    gambar: "",
    demo: "project-website/rumahmedis/",
    repo: ""
  },
  {
    id: "07",
    type: "website",
    nama: "Sistem Haji Modern",
    kategori: "SISTEM INFORMASI",
    inisial: "SH",
    warna: "#263a31",
    ringkas: "Sistem informasi bertema pengelolaan layanan dan data haji.",
    fungsi: "Mendukung pengelolaan informasi dan data yang berkaitan dengan layanan haji.",
    belajar: "Mempelajari pengembangan sistem informasi dan pengelolaan data.",
    teknologi: ["PHP", "MySQL", "JavaScript"],
    gambar: "",
    demo: "project-website/sistem_haji_modern/",
    repo: ""
  },
  {
    id: "08",
    type: "website",
    nama: "Tugu Ireng Shop",
    kategori: "WEBSITE TOKO",
    inisial: "TI",
    warna: "#30243b",
    ringkas: "Website toko dengan identitas Tugu Ireng Shop.",
    fungsi: "Memperkenalkan toko dan menampilkan informasi produk kepada pengunjung.",
    belajar: "Mempelajari desain website bisnis dan penyusunan katalog.",
    teknologi: ["Website", "E-Commerce"],
    gambar: "",
    demo: "project-website/Tugu_Ireng_SHOP/",
    repo: ""
  },
  {
    id: "09",
    type: "website",
    nama: "Web Donasi",
    kategori: "WEBSITE SOSIAL",
    inisial: "WD",
    warna: "#263a31",
    ringkas: "Website bertema kegiatan sosial dan penggalangan donasi.",
    fungsi: "Menyampaikan informasi program sosial dan mengajak pengunjung berpartisipasi.",
    belajar: "Mempelajari desain website sosial dan penyajian informasi program.",
    teknologi: ["HTML", "CSS", "JavaScript"],
    gambar: "",
    demo: "project-website/Web_Donasi/",
    repo: ""
  },
  {
    id: "10",
    type: "website",
    nama: "Web Kesehatan",
    kategori: "WEBSITE KESEHATAN",
    inisial: "WK",
    warna: "#1c3444",
    ringkas: "Website yang berfokus pada informasi dan edukasi kesehatan.",
    fungsi: "Menyajikan informasi kesehatan dalam format digital yang mudah diakses.",
    belajar: "Mempelajari struktur konten dan desain website informatif.",
    teknologi: ["Website", "UI/UX"],
    gambar: "",
    demo: "project-website/Web_Kesehatan/",
    repo: ""
  },
  {
    id: "11",
    type: "website",
    nama: "Web Komunitas",
    kategori: "WEBSITE KOMUNITAS",
    inisial: "WK",
    warna: "#24364d",
    ringkas: "Website untuk memperkenalkan komunitas dan aktivitasnya.",
    fungsi: "Menyediakan informasi komunitas, kegiatan, dan informasi bagi anggota.",
    belajar: "Mempelajari penyusunan halaman komunitas dan pengalaman pengguna.",
    teknologi: ["Website", "UI/UX"],
    gambar: "",
    demo: "project-website/Web_Komunitas/",
    repo: ""
  },
  {
    id: "12",
    type: "website",
    nama: "Web Restaurant",
    kategori: "WEBSITE RESTORAN",
    inisial: "WR",
    warna: "#493323",
    ringkas: "Website restoran untuk memperkenalkan menu dan layanan.",
    fungsi: "Menampilkan informasi restoran, menu, dan pengalaman kuliner.",
    belajar: "Mempelajari desain website restoran dan penyajian informasi menu.",
    teknologi: ["Website", "UI/UX"],
    gambar: "",
    demo: "project-website/Web_Restaurant/",
    repo: ""
  },
  {
    id: "13",
    type: "website",
    nama: "Web Travel",
    kategori: "WEBSITE PERJALANAN",
    inisial: "WT",
    warna: "#24364d",
    ringkas: "Website bertema perjalanan, wisata, dan destinasi.",
    fungsi: "Menyajikan informasi destinasi dan layanan perjalanan kepada pengunjung.",
    belajar: "Mempelajari desain website travel dan penyajian informasi destinasi.",
    teknologi: ["HTML", "CSS", "JavaScript"],
    gambar: "",
    demo: "project-website/Web_Trevel/",
    repo: ""
  },

  {
    id: "14",
    type: "ai",
    nama: "AI Chat Workspace",
    kategori: "PROJECT AI",
    inisial: "AI",
    warna: "#24364d",
    ringkas: "Project berbasis AI untuk membantu interaksi dan pekerjaan digital.",
    fungsi: "Menggunakan kecerdasan buatan untuk membantu pengguna berinteraksi dengan informasi.",
    belajar: "Mempelajari antarmuka AI dan integrasi layanan kecerdasan buatan.",
    teknologi: ["AI", "JavaScript", "Web"],
    gambar: "assets/images/projects/projec_3.jpg",
    demo: "",
    repo: ""
  },
  {
    id: "15",
    type: "design",
    nama: "Koleksi Logo",
    kategori: "IDENTITAS VISUAL",
    inisial: "L",
    warna: "#30243b",
    ringkas: "Kumpulan eksplorasi logo dan monogram.",
    fungsi: "Membangun identitas visual melalui bentuk huruf, simbol, dan komposisi.",
    belajar: "Mempelajari makna logo, bentuk, warna, dan keterbacaan identitas.",
    teknologi: ["Logo", "Branding", "Desain"],
    gambar: "",
    demo: "",
    repo: ""
  },
  {
    id: "16",
    type: "design",
    nama: "Koleksi Poster",
    kategori: "DESAIN POSTER",
    inisial: "P",
    warna: "#3a3021",
    ringkas: "Kumpulan poster produk dengan pendekatan visual modern.",
    fungsi: "Menyampaikan pesan produk melalui tipografi, komposisi, dan warna.",
    belajar: "Mempelajari hierarki informasi dan keseimbangan komposisi.",
    teknologi: ["Poster", "Desain Produk", "Visual"],
    gambar: "",
    demo: "",
    repo: ""
  },

  {
    id: "17",
    type: "certificate",
    nama: "Dasar Pemrograman Web",
    kategori: "SERTIFIKAT DICODING",
    inisial: "DP",
    warna: "#1c3444",
    ringkas: "Sertifikat kelas Dasar Pemrograman Web.",
    fungsi: "Menunjukkan pembelajaran dasar HTML, CSS, dan JavaScript.",
    belajar: "Dasar pemrograman web dan struktur halaman.",
    teknologi: ["HTML", "CSS", "JavaScript"],
    gambar: "assets/images/certificates/Sertifikat_Dasar_Pemrograman_Web.jpg",
    demo: "",
    repo: ""
  },
  {
    id: "18",
    type: "certificate",
    nama: "Pemrograman JavaScript",
    kategori: "SERTIFIKAT DICODING",
    inisial: "JS",
    warna: "#1c3444",
    ringkas: "Sertifikat kelas Pemrograman JavaScript.",
    fungsi: "Menunjukkan pembelajaran dasar pemrograman JavaScript.",
    belajar: "JavaScript, DOM, dan logika pemrograman.",
    teknologi: ["JavaScript"],
    gambar: "assets/images/certificates/Seritifikat_Pemrograman_JavaScript.jpg",
    demo: "",
    repo: ""
  },
  {
    id: "19",
    type: "certificate",
    nama: "Back-End Pemula dengan JavaScript",
    kategori: "SERTIFIKAT DICODING",
    inisial: "BE",
    warna: "#1c3444",
    ringkas: "Sertifikat kelas Back-End Pemula dengan JavaScript.",
    fungsi: "Menunjukkan pembelajaran dasar back-end menggunakan JavaScript.",
    belajar: "Server, REST API, dan pengelolaan data back-end.",
    teknologi: ["Node.js", "JavaScript", "REST API"],
    gambar: "assets/images/certificates/Sertifikat_Back-End_Pemula_dengan_JavaScript.jpg",
    demo: "",
    repo: ""
  },
  {
    id: "20",
    type: "certificate",
    nama: "Front-End",
    kategori: "SERTIFIKAT DICODING",
    inisial: "FE",
    warna: "#1c3444",
    ringkas: "Sertifikat kelas Front-End.",
    fungsi: "Menunjukkan pembelajaran pembuatan tampilan website interaktif.",
    belajar: "Frontend, desain responsif, dan interaksi website.",
    teknologi: ["HTML", "CSS", "JavaScript"],
    gambar: "assets/images/certificates/Sertifikat_Front-End.jpg",
    demo: "",
    repo: ""
  },
  {
    id: "21",
    type: "certificate",
    nama: "Full-stack Web Deployment",
    kategori: "SERTIFIKAT DICODING",
    inisial: "FD",
    warna: "#1c3444",
    ringkas: "Sertifikat kelas Full-stack Web Deployment.",
    fungsi: "Menunjukkan pembelajaran proses deployment aplikasi web.",
    belajar: "Proses deployment aplikasi web full-stack.",
    teknologi: ["Deployment", "Web"],
    gambar: "assets/images/certificates/Sertifikat_Full-stack_Web_Deployment.jpg",
    demo: "",
    repo: ""
  },
  {
    id: "22",
    type: "certificate",
    nama: "Python",
    kategori: "SERTIFIKAT DICODING",
    inisial: "PY",
    warna: "#1c3444",
    ringkas: "Sertifikat kelas Python.",
    fungsi: "Menunjukkan pembelajaran dasar pemrograman Python.",
    belajar: "Sintaks Python dan logika pemrograman.",
    teknologi: ["Python"],
    gambar: "assets/images/certificates/Sertifikat_Python.jpg",
    demo: "",
    repo: ""
  },
  {
    id: "23",
    type: "certificate",
    nama: "SQL",
    kategori: "SERTIFIKAT DICODING",
    inisial: "SQ",
    warna: "#1c3444",
    ringkas: "Sertifikat kelas SQL.",
    fungsi: "Menunjukkan pembelajaran dasar pengelolaan database.",
    belajar: "Query, relasi tabel, dan manipulasi data.",
    teknologi: ["SQL", "Database"],
    gambar: "assets/images/certificates/Sertifikat_SQL.jpg",
    demo: "",
    repo: ""
  },
  {
    id: "24",
    type: "certificate",
    nama: "Data Analysis",
    kategori: "SERTIFIKAT DICODING",
    inisial: "DA",
    warna: "#1c3444",
    ringkas: "Sertifikat kelas Data Analysis.",
    fungsi: "Menunjukkan pembelajaran dasar analisis data.",
    belajar: "Mengolah, menganalisis, dan menyajikan data.",
    teknologi: ["Data Analysis", "Python"],
    gambar: "assets/images/certificates/Sertifikag_Data_Analisy.jpg",
    demo: "",
    repo: ""
  },
  {
    id: "25",
    type: "certificate",
    nama: "Software Engineering",
    kategori: "SERTIFIKAT DICODING",
    inisial: "SE",
    warna: "#1c3444",
    ringkas: "Sertifikat kelas Software Engineering.",
    fungsi: "Menunjukkan pembelajaran dasar rekayasa perangkat lunak.",
    belajar: "Siklus pengembangan perangkat lunak dan kolaborasi.",
    teknologi: ["Software Engineering"],
    gambar: "assets/images/certificates/Sertifikat_Software_Engineering.jpg",
    demo: "",
    repo: ""
  },
  {
    id: "26",
    type: "certificate",
    nama: "Introduction to Financial Literacy",
    kategori: "SERTIFIKAT DICODING",
    inisial: "FL",
    warna: "#1c3444",
    ringkas: "Sertifikat kelas Introduction to Financial Literacy.",
    fungsi: "Menunjukkan pembelajaran dasar literasi keuangan.",
    belajar: "Konsep dasar keuangan dan pengelolaan uang.",
    teknologi: ["Financial Literacy"],
    gambar: "assets/images/certificates/Sertifikat_Introduction_to_Financial_Literacy.jpg",
    demo: "",
    repo: ""
  },
  {
    id: "27",
    type: "certificate",
    nama: "Pengembangan Diri",
    kategori: "SERTIFIKAT DICODING",
    inisial: "PD",
    warna: "#1c3444",
    ringkas: "Sertifikat kelas Pengembangan Diri.",
    fungsi: "Menunjukkan pembelajaran soft skill dan pengembangan diri.",
    belajar: "Komunikasi, keterampilan interpersonal, dan manajemen diri.",
    teknologi: ["Soft Skills"],
    gambar: "assets/images/certificates/Sertifikat_Pengembangan_Diri.jpg",
    demo: "",
    repo: ""
  }
];


/* ========================================
   HELPER
======================================== */
const $ = selector => document.querySelector(selector);
const $$ = selector => document.querySelectorAll(selector);


/* ========================================
   RENDER BIDANG KEMAMPUAN
======================================== */
function renderSkills() {
  $("#focusGrid").innerHTML = bidang.map((item, index) => `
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
        <div class="focus-fill" data-value="${item.nilai}"></div>
      </div>

      <div class="focus-open">
        <span>Lihat detail bidang</span>
        <span>↗</span>
      </div>
    </article>
  `).join("");

  // REVISI: Menambahkan persentase dan bar di bagian Teknologi
  $("#skillGroups").innerHTML = bidang.map((item, index) => `
    <article class="skill-group reveal">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
        <h3 style="margin: 0;">${item.nama}</h3>
        <span style="color: var(--blue); font-weight: bold; font-size: 14px;">${item.nilai}%</span>
      </div>
      
      <div class="focus-track" style="margin-top: 10px; margin-bottom: 20px;">
        <div class="focus-fill" data-value="${item.nilai}"></div>
      </div>

      <p>${item.deskripsi}</p>
      <div class="tags">
        ${Object.values(item.teknologi).flat().map(tech => `
          <span>${tech}</span>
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

  $("#skillModalCategory").textContent = "DETAIL BIDANG KEAHLIAN";
  $("#skillModalTitle").textContent = item.nama;
  $("#skillModalPercent").textContent = `${item.nilai}%`;
  $("#skillModalDescription").textContent = item.deskripsi;
  $("#skillModalWork").textContent = item.pekerjaan;
  $("#skillModalCareer").textContent = item.perusahaan;

  const labels = {
    bahasa: "Bahasa Pemrograman",
    framework: "Framework & Library",
    database: "Database",
    software: "Software",
    tools: "Tools & Layanan"
  };

  $("#skillModalTechnology").innerHTML = Object.entries(item.teknologi)
    .map(([key, values]) => `
      <div class="technology-box">
        <h4>${labels[key] || key}</h4>
        <p>${values.join(" · ")}</p>
      </div>
    `).join("");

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
  $("#focusGrid").addEventListener("click", event => {
    const card = event.target.closest("[data-skill]");
    if (card) openSkill(Number(card.dataset.skill));
  });

  $("#focusGrid").addEventListener("keydown", event => {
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
  const count = type => projects.filter(project => project.type === type).length;

  $("#websiteCount").textContent = String(count("website")).padStart(2, "0");
  $("#designCount").textContent = String(count("design")).padStart(2, "0");
  $("#certificateCount").textContent = String(count("certificate")).padStart(2, "0");
  $("#projectCount").textContent = String(projects.length).padStart(2, "0");
}


/* ========================================
   RENDER PROJECT (HANYA 2 DI BERANDA)
======================================== */
function renderProjects(type = "website") {
  const projectList = $("#projectList");
  
  // Cek apakah ini halaman beranda (index) atau halaman detail (semua-karya)
  const isHomepage = !window.location.pathname.includes("semua-karya.html");

  let filteredProjects = type === "all"
    ? projects
    : projects.filter(project => project.type === type);

  const totalProjects = filteredProjects.length;

  // Jika di beranda, potong array hanya menjadi 2 item
  if (isHomepage) {
    filteredProjects = filteredProjects.slice(0, 2);
  }

  if (!filteredProjects.length) {
    projectList.innerHTML = `
      <div class="empty-project">
        <p>Belum ada karya pada kategori ini.</p>
      </div>
    `;
    return;
  }

  projectList.innerHTML = filteredProjects.map(project => {
    const projectImage = project.gambar
      ? project.type === "certificate"
        ? `
          <button
            class="certificate-image-button"
            type="button"
            data-certificate-image="${project.id}"
            aria-label="Perbesar ${project.nama}"
          >
            <img
              src="${project.gambar}"
              alt="${project.nama}"
              loading="lazy"
              onerror="this.parentElement.style.display='none'"
            >
            <span class="certificate-zoom">⌕</span>
          </button>
        `
        : `<img src="${project.gambar}" alt="${project.nama}" loading="lazy">`
      : `<span class="project-mark">${project.inisial}</span>`;

    const directLink = project.demo
      ? `
        <a href="${project.demo}" target="_blank" rel="noopener noreferrer">
          Buka website ↗
        </a>
      `
      : `
        <span class="project-link-disabled">
          Link belum tersedia
        </span>
      `;

    return `
      <article class="project reveal">
        <div
          class="project-art"
          style="--art-color:${project.warna};--art-glow:${project.warna}"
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
            ${project.teknologi.map(tech => `<span>${tech}</span>`).join("")}
          </div>

          <div class="project-actions">
            ${directLink}
          </div>
        </div>
      </article>
    `;
  }).join("");

  // Jika berada di beranda dan total karya lebih dari 2, tambahkan tombol "Lihat Semua Karya"
  if (isHomepage && totalProjects > 2) {
    projectList.innerHTML += `
      <div style="grid-column: 1 / -1; text-align: center; margin-top: 20px;">
        <a href="semua-karya.html?tipe=${type}" class="button button-outline">
          Lihat Semua Karya ${type.charAt(0).toUpperCase() + type.slice(1)} ↗
        </a>
      </div>
    `;
  }

  observeReveals();
  animateSkillBars();
}


/* ========================================
   DETAIL PROJECT (HANYA JIKA DI HALAMAN SEMUA-KARYA)
======================================== */
function openProject(projectId) {
  const project = projects.find(item => item.id === projectId);
  if (!project) return;

  $("#modalCategory").textContent = project.kategori;
  $("#modalTitle").textContent = project.nama;
  $("#modalDescription").textContent = project.ringkas;
  $("#modalPurpose").textContent = project.fungsi;
  $("#modalLearning").textContent = project.belajar;

  $("#modalTags").innerHTML = project.teknologi
    .map(tech => `<span>${tech}</span>`)
    .join("");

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

  tabs.forEach(button => {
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
  const project = projects.find(item => item.id === projectId);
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
  $("#lightboxImage").src = "";
  document.body.classList.remove("modal-open");
}

function setupCertificateLightbox() {
  $("#projectList").addEventListener("click", event => {
    const button = event.target.closest("[data-certificate-image]");
    if (button) openCertificate(button.dataset.certificateImage);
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

  navLinks.querySelectorAll("a").forEach(link => {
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
    $$(".reveal").forEach(element => element.classList.add("show"));
    return;
  }

  if (revealObserver) revealObserver.disconnect();

  revealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  $$(".reveal").forEach(element => {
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

  const barObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const bar = entry.target;
        bar.style.width = `${bar.dataset.value}%`;
        barObserver.unobserve(bar);
      }
    });
  }, { threshold: 0.2 });

  bars.forEach(bar => barObserver.observe(bar));
}


/* ========================================
   NAVIGASI AKTIF SAAT SCROLL
======================================== */
function setupActiveNavigation() {
  const sections = $$("main section[id]");
  const navItems = $$(".nav-links a");

  if (!("IntersectionObserver" in window)) return;

  const sectionObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;

      navItems.forEach(link => {
        link.classList.toggle(
          "active",
          link.getAttribute("href") === `#${entry.target.id}`
        );
      });
    });
  }, {
    rootMargin: "-35% 0px -55% 0px"
  });

  sections.forEach(section => sectionObserver.observe(section));
}


/* ========================================
   EVENT MODAL
======================================== */
function setupModal() {
  // Hanya daftarkan klik jika elemen modal ada di halaman
  const projectList = $("#projectList");
  if (projectList) {
    projectList.addEventListener("click", event => {
      const button = event.target.closest("[data-project]");
      if (button) openProject(button.dataset.project);
    });
  }

  const modalClose = $("#modalClose");
  if (modalClose) modalClose.addEventListener("click", closeProject);

  $$("[data-close-modal]").forEach(element => {
    element.addEventListener("click", closeProject);
  });

  document.addEventListener("keydown", event => {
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
  const yearEl = $("#currentYear");
  if (yearEl) yearEl.textContent = new Date().getFullYear();
}


/* ========================================
   JALANKAN SEMUA FITUR
======================================== */
function initPortfolio() {
  renderSkills();
  updateCounts();
  
  // Cek halaman saat ini
  const isHomepage = !window.location.pathname.includes("semua-karya.html");

  if (isHomepage) {
    renderProjects("website"); // Beranda mulai dari tab website
  } else {
    // Jika di halaman semua-karya.html, baca parameter URL
    const urlParams = new URLSearchParams(window.location.search);
    const tipeKarya = urlParams.get('tipe') || 'all';
    
    // Set tab yang aktif sesuai URL
    const tabs = $$("[data-project-type]");
    tabs.forEach(tab => {
      tab.classList.remove("active");
      if (tab.dataset.projectType === tipeKarya) {
        tab.classList.add("active");
      }
    });

    renderProjects(tipeKarya); // Render semua karya tanpa batasan 2
  }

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