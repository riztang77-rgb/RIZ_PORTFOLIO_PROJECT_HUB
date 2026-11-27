/* =========================================================
   RIZ/LAB — Project Hub Data
   Cara edit: tambah/ubah objek di array `projects` di bawah.
   Format tiap project:
   {
     name  : "Nama project yang muncul di kartu",
     cat   : "commerce | system | website | portfolio",
     label : "Tag kecil di atas judul",
     desc  : "Penjelasan 1-2 baris",
     stack : ["HTML","CSS","JS"],
     path  : "projects/NAMA_FOLDER/index.html",
     img   : "assets/images/projects/nama-gambar.png"  <-- screenshot full-page
   }
   ========================================================= */

const projects = [
  {
    name: "RIZZ STORE",
    cat: "commerce",
    label: "E-commerce",
    desc: "Toko online elektronik & lifestyle modern dengan katalog produk, kategori, dan promo.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/Ecommer/index.html",
    img: "assets/images/projects/rizz-store.png",
    code: "SHOP"
  },
  {
    name: "RIZZ STORE — Formal",
    cat: "commerce",
    label: "Commerce + Company",
    desc: "Versi RIZZ STORE dengan halaman kategori dan struktur website perusahaan yang dipisah per modul.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/RIZZ_STORE_ECOMMERCE_FORMAL/index.html",
    img: "assets/images/projects/rizz-store.png",
    code: "RIZZ / FORMAL"
  },
  {
    name: "RIZZ STORE — Modern",
    cat: "commerce",
    label: "Commerce + Company",
    desc: "Eksplorasi tampilan modern RIZZ STORE dengan halaman kategori, tentang, struktur, dan visi-misi.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/RIZZ_STORE_ECOMMERCE_MODERN/index.html",
    img: "assets/images/projects/rizz-store.png",
    code: "RIZZ / MODERN"
  },
  {
    name: "RS ANAVERSE",
    cat: "website",
    label: "Healthcare Website",
    desc: "Website informasi kesehatan & rumah sakit dengan jadwal dokter dan layanan unggulan.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/Web_Kesehatan/sehat.html",
    img: "assets/images/projects/web-sehat.png",
    code: "HEALTH"
  },
  {
    name: "Pelita Berbagi",
    cat: "website",
    label: "Donation Website",
    desc: "Platform donasi online dengan program kampanye, informasi dana tersalurkan, dan FAQ.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/Web_Donasi/donasi.html",
    img: "assets/images/projects/pelita-donasi.png",
    code: "DONATE"
  },
  {
    name: "Wanderly Travel",
    cat: "website",
    label: "Travel Website",
    desc: "Landing page travel & booking paket wisata dengan destinasi populer dan rekomendasi hotel.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/Web_Trevel/trevel.html",
    img: "assets/images/projects/wanderly-travel.png",
    code: "TRAVEL"
  },
  {
    name: "RasaNusa Restaurant",
    cat: "website",
    label: "Restaurant Website",
    desc: "Website restoran Nusantara dengan menu, galeri, reservasi, dan halaman admin.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/Web_Restaurant/index.html",
    img: "assets/images/projects/rasanusa-resto.png",
    code: "FOOD"
  },
  {
    name: "NEXORA Event",
    cat: "website",
    label: "Event Website",
    desc: "Landing page event teknologi futuristik dengan jadwal speaker, tiket, dan countdown.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/Web_Acara/index.html",
    img: "assets/images/projects/nexora-event.png",
    code: "EVENT"
  },
  {
    name: "Komunitas Nusantara",
    cat: "website",
    label: "Community Website",
    desc: "Website komunitas & jejaring anggota dengan profil komunitas, kegiatan, dan galeri.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/Web_Komunitas/index.html",
    img: "assets/images/projects/komunitas-nusantara.png",
    code: "COMM"
  },
  {
    name: "Web Kelas",
    cat: "website",
    label: "Education Website",
    desc: "Landing page kursus online dengan daftar kelas, mentor, dan testimoni siswa.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/Web_Kelas/index.html",
    img: "assets/images/projects/web-kelas.png",
    code: "CLASS"
  },
  {
    name: "Tugu Ireng SHOP",
    cat: "website",
    label: "Landing Page",
    desc: "Landing page coffee shop lokal dengan produk kopi, testimoni, dan informasi outlet.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/Tugu_Ireng_SHOP/index.html",
    img: "assets/images/projects/tugu-ireng-shop.png",
    code: "COFFEE"
  },
  {
    name: "Kopi Kenangan Senja",
    cat: "website",
    label: "Landing Page",
    desc: "Project UTS pemrograman: landing page kopi sederhana dengan menu dan kontak.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/Kopi_Kenangan_Senja/index.html",
    img: "assets/images/projects/kopi-kenangan-senja.png",
    code: "UTS"
  },
  {
    name: "AI Chat Workspace",
    cat: "website",
    label: "UI Mockup",
    desc: "UI mockup workspace chat AI dengan sidebar percakapan dan panel pengaturan model.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/Web_CV/index.html",
    img: "assets/images/projects/ai-chat-workspace.png",
    code: "AI / UI"
  },
  {
    name: "Sistem Haji Modern",
    cat: "system",
    label: "Information System",
    desc: "Sistem pengelolaan data jamaah dan keuangan dengan login, dashboard, database SQL, dan verifikasi.",
    stack: ["PHP", "MySQL", "Auth"],
    path: "projects/sistem_haji_modern/index.php",
    img: "",
    code: "HAJI / SYSTEM"
  },
  {
    name: "Rumah Medis",
    cat: "system",
    label: "Healthcare System",
    desc: "Sistem rumah medis dengan modul dokter, pasien, obat, poliklinik, dan rekaman medis.",
    stack: ["PHP", "MySQL", "Bootstrap"],
    path: "projects/rumahmedis/index.php",
    img: "",
    code: "MEDIS / SYSTEM"
  },
  {
    name: "CV Online",
    cat: "portfolio",
    label: "Portfolio",
    desc: "Portfolio dengan bagian about, education, experience, skills, services, project, certificate, dan contact.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/cv-online/index.html",
    img: "",
    code: "CV / ONLINE"
  },
  {
    name: "Web CV Kece",
    cat: "portfolio",
    label: "Portfolio",
    desc: "Project portfolio alternatif yang disimpan terpisah agar tidak bercampur dengan CV utama.",
    stack: ["HTML", "CSS", "JS"],
    path: "projects/web_cv_kece/index.html",
    img: "",
    code: "CV / ALT"
  }
];

const grid = document.querySelector("#projectGrid");
const filters = document.querySelector("#filters");

function render(filter = "all") {
  grid.innerHTML = projects
    .filter((p) => filter === "all" || p.cat === filter)
    .map((p) => {
      const coverStyle = p.img
        ? `style="background-image:url('${p.img}')"`
        : "";
      return `
        <article class="project-card">
          <div class="project-cover" ${coverStyle}>
            <span class="cover-code">${p.code}</span>
          </div>
          <div class="project-body">
            <span class="tag">${p.label}</span>
            <h3>${p.name}</h3>
            <p>${p.desc}</p>
            <div class="project-meta">${p.stack.map((s) => `<span class="chip">${s}</span>`).join("")}</div>
            <a class="project-link" href="${p.path}">Buka project ↗</a>
          </div>
        </article>`;
    })
    .join("");
}

filters.addEventListener("click", (e) => {
  const btn = e.target.closest(".filter");
  if (!btn) return;
  document.querySelectorAll(".filter").forEach((x) => x.classList.remove("active"));
  btn.classList.add("active");
  render(btn.dataset.filter);
});

render();
