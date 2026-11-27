/*
|--------------------------------------------------------------------------
| PORTFOLIO DATA
|--------------------------------------------------------------------------
| Edit project descriptions and links sesuai project aslimu.
| Jangan mencantumkan fitur yang belum benar-benar dibuat.
*/

const expertiseData = [
    {
        title: "Software Engineering",
        percentage: 88,
        icon: "</>",
        description:
            "Membangun aplikasi dengan struktur kode yang terorganisir, mudah dikembangkan, dan dapat dipelihara.",
        role: "Software Engineer / Application Developer",
        technologies: ["PHP", "JavaScript", "Laravel", "MySQL"]
    },
    {
        title: "Full-Stack Development",
        percentage: 70,
        icon: "⌘",
        description:
            "Mengembangkan website dari sisi tampilan frontend hingga backend, database, dan proses aplikasi.",
        role: "Full-Stack Developer / Web Developer",
        technologies: ["HTML", "CSS", "JavaScript", "PHP", "Laravel"]
    },
    {
        title: "Data Analytics",
        percentage: 69,
        icon: "▥",
        description:
            "Mengolah data, mencari pola, dan menyajikan informasi yang membantu perusahaan mengambil keputusan.",
        role: "Data Analyst / Junior Data Analyst",
        technologies: ["SQL", "Python", "Excel", "Data Visualization"]
    },
    {
        title: "Agentic AI",
        percentage: 50,
        icon: "✧",
        description:
            "Mempelajari sistem AI yang dapat menggunakan tools dan menjalankan rangkaian tugas untuk membantu pengguna.",
        role: "AI Engineer / AI Automation Developer",
        technologies: ["Python", "AI API", "Prompt Design", "Automation"]
    }
];

const skillsData = [
    {
        name: "HTML",
        percentage: 90,
        description: "Membuat struktur halaman website."
    },
    {
        name: "CSS",
        percentage: 85,
        description: "Mengatur tampilan, layout, dan responsive design."
    },
    {
        name: "JavaScript",
        percentage: 70,
        description: "Membuat interaksi dan fungsi dinamis pada website."
    },
    {
        name: "PHP",
        percentage: 75,
        description: "Membuat proses backend dan aplikasi web."
    },
    {
        name: "Laravel",
        percentage: 65,
        description: "Mengembangkan aplikasi web menggunakan framework Laravel."
    },
    {
        name: "MySQL",
        percentage: 70,
        description: "Menyimpan dan mengelola data aplikasi."
    },
    {
        name: "Git & GitHub",
        percentage: 80,
        description: "Mengelola versi kode dan repository project."
    },
    {
        name: "Python",
        percentage: 50,
        description: "Sedang mengembangkan kemampuan untuk data dan AI."
    },
    {
        name: "Figma",
        percentage: 60,
        description: "Membuat konsep UI/UX dan desain antarmuka."
    }
];

/*
|--------------------------------------------------------------------------
| PROJECT DATA
|--------------------------------------------------------------------------
| category:
| website = Website
| ai      = AI
| design  = Desain
|
| image:
| Masukkan path gambar preview project.
| Contoh: "assets/projects/nexora.png"
|
| repo dan demo:
| Masukkan link asli jika sudah tersedia.
*/

const projectsData = [
    {
        id: 1,
        title: "AI Chat Workspace",
        category: "ai",
        year: "2026",
        icon: "AI",
        image: "",
        summary:
            "Project workspace berbasis AI yang dirancang untuk membantu pengguna berinteraksi dengan sistem AI.",
        purpose:
            "Membantu pengguna mendapatkan informasi dan menyelesaikan kebutuhan melalui antarmuka percakapan AI.",
        contribution:
            "Mengembangkan project sebagai bagian dari pembelajaran web dan eksplorasi teknologi AI.",
        technologies: ["HTML", "CSS", "JavaScript", "AI"],
        repo: "",
        demo: ""
    },
    {
        id: 2,
        title: "Pelita Berbagi",
        category: "website",
        year: "2026",
        icon: "PB",
        image: "",
        summary:
            "Website bertema donasi dan berbagi untuk mendukung kegiatan sosial.",
        purpose:
            "Menyediakan media digital yang membantu memperkenalkan kegiatan berbagi dan mengajak pengguna berpartisipasi.",
        contribution:
            "Membuat project website dengan fokus pada penyampaian informasi dan pengalaman pengguna.",
        technologies: ["HTML", "CSS", "JavaScript"],
        repo: "",
        demo: ""
    },
    {
        id: 3,
        title: "Wanderly Travel",
        category: "website",
        year: "2026",
        icon: "WT",
        image: "",
        summary:
            "Website bertema travel untuk menampilkan informasi dan inspirasi perjalanan.",
        purpose:
            "Membantu pengguna menemukan informasi perjalanan melalui tampilan website yang terstruktur.",
        contribution:
            "Mengembangkan project website travel sebagai latihan desain dan pengembangan antarmuka.",
        technologies: ["HTML", "CSS", "JavaScript"],
        repo: "",
        demo: ""
    },
    {
        id: 4,
        title: "Nexora",
        category: "website",
        year: "2026",
        icon: "NX",
        image: "",
        summary:
            "Project marketplace elektronik dan gadget yang dikembangkan menggunakan Laravel.",
        purpose:
            "Membangun platform marketplace untuk menampilkan dan mengelola produk elektronik.",
        contribution:
            "Mengembangkan project marketplace menggunakan Laravel dan MySQL. Project masih dalam proses pengembangan.",
        technologies: ["Laravel", "PHP", "MySQL", "JavaScript"],
        repo: "",
        demo: ""
    },
    {
        id: 5,
        title: "Logo & Poster Design",
        category: "design",
        year: "2026",
        icon: "✦",
        image: "",
        summary:
            "Kumpulan karya desain logo, monogram, dan poster produk.",
        purpose:
            "Menyampaikan identitas, karakter, dan pesan visual melalui desain yang sederhana dan mudah diingat.",
        contribution:
            "Membuat konsep desain, memilih bentuk dan warna, serta menyusun komposisi visual.",
        technologies: ["Visual Design", "Branding", "Poster Design", "Figma"],
        repo: "",
        demo: ""
    }
];

/*
|--------------------------------------------------------------------------
| CATEGORY LABELS
|--------------------------------------------------------------------------
*/

const categoryLabels = {
    website: "Website",
    ai: "AI",
    design: "Desain"
};

/*
|--------------------------------------------------------------------------
| RENDER EXPERTISE
|--------------------------------------------------------------------------
*/

const expertiseGrid = document.getElementById("expertiseGrid");

expertiseGrid.innerHTML = expertiseData.map(item => `
    <article class="expertise-card">
        <div class="expertise-top">
            <div class="expertise-icon">${item.icon}</div>
            <span class="expertise-percent">${item.percentage}%</span>
        </div>

        <h3>${item.title}</h3>
        <p>${item.description}</p>

        <p class="company-role">
            <strong>Career:</strong> ${item.role}
        </p>

        <div class="tech-tags">
            ${item.technologies.map(technology => `
                <span>${technology}</span>
            `).join("")}
        </div>
    </article>
`).join("");

/*
|--------------------------------------------------------------------------
| RENDER SKILLS
|--------------------------------------------------------------------------
*/

const skillsList = document.getElementById("skillsList");

skillsList.innerHTML = skillsData.map(skill => `
    <div class="skill-item">
        <div class="skill-info">
            <span>${skill.name}</span>
            <span>${skill.percentage}%</span>
        </div>

        <div class="skill-track">
            <div
                class="skill-fill"
                data-width="${skill.percentage}%"
                title="${skill.description}"
            ></div>
        </div>
    </div>
`).join("");

/*
|--------------------------------------------------------------------------
| PROJECT COUNT
|--------------------------------------------------------------------------
*/

document.getElementById("projectCount").textContent =
    String(projectsData.length).padStart(2, "0");

document.getElementById("skillCount").textContent =
    String(skillsData.length).padStart(2, "0");

document.getElementById("currentYear").textContent =
    new Date().getFullYear();

/*
|--------------------------------------------------------------------------
| PROJECT RENDERING
|--------------------------------------------------------------------------
*/

const projectsGrid = document.getElementById("projectsGrid");
const projectTotal = document.getElementById("projectTotal");

function renderProjects(filter = "all") {
    const filteredProjects = filter === "all"
        ? projectsData
        : projectsData.filter(project => project.category === filter);

    projectTotal.textContent =
        `${filteredProjects.length} project${filteredProjects.length !== 1 ? "s" : ""}`;

    if (filteredProjects.length === 0) {
        projectsGrid.innerHTML = `
            <div class="empty-projects">
                <p>Belum ada project pada kategori ini.</p>
            </div>
        `;
        return;
    }

    projectsGrid.innerHTML = filteredProjects.map(project => {
        const coverContent = project.image
            ? `<img src="${project.image}" alt="Preview ${project.title}" class="project-image">`
            : `<span class="project-cover-icon">${project.icon}</span>`;

        return `
            <article class="project-card">
                <div class="project-cover">
                    <span class="project-cover-label">
                        ${categoryLabels[project.category]}
                    </span>
                    ${coverContent}
                </div>

                <div class="project-content">
                    <div class="project-meta">
                        <span class="project-category">
                            ${categoryLabels[project.category]}
                        </span>
                        <span class="project-year">${project.year}</span>
                    </div>

                    <h3>${project.title}</h3>
                    <p>${project.summary}</p>

                    <div class="project-bottom">
                        <div class="tech-tags">
                            ${project.technologies.slice(0, 3).map(technology => `
                                <span>${technology}</span>
                            `).join("")}
                        </div>

                        <button
                            class="project-detail-button"
                            data-project-id="${project.id}"
                        >
                            View Details ↗
                        </button>
                    </div>
                </div>
            </article>
        `;
    }).join("");
}

renderProjects();

/*
|--------------------------------------------------------------------------
| PROJECT FILTER
|--------------------------------------------------------------------------
*/

const filterButtons = document.querySelectorAll(".filter-button");

filterButtons.forEach(button => {
    button.addEventListener("click", () => {
        filterButtons.forEach(item => item.classList.remove("active"));

        button.classList.add("active");

        renderProjects(button.dataset.filter);
    });
});

/*
|--------------------------------------------------------------------------
| PROJECT DETAIL MODAL
|--------------------------------------------------------------------------
*/

const projectModal = document.getElementById("projectModal");
const modalClose = document.getElementById("modalClose");

function openProjectModal(projectId) {
    const project = projectsData.find(item => item.id === Number(projectId));

    if (!project) return;

    document.getElementById("modalCategory").textContent =
        categoryLabels[project.category];

    document.getElementById("modalTitle").textContent =
        project.title;

    document.getElementById("modalDescription").textContent =
        project.summary;

    document.getElementById("modalPurpose").textContent =
        project.purpose;

    document.getElementById("modalContribution").textContent =
        project.contribution;

    document.getElementById("modalTech").innerHTML =
        project.technologies.map(technology => `
            <span>${technology}</span>
        `).join("");

    const modalActions = document.getElementById("modalActions");

    let actionLinks = "";

    if (project.repo) {
        actionLinks += `
            <a href="${project.repo}" target="_blank" rel="noopener">
                GitHub Repository ↗
            </a>
        `;
    }

    if (project.demo) {
        actionLinks += `
            <a href="${project.demo}" target="_blank" rel="noopener">
                Live Demo ↗
            </a>
        `;
    }

    if (!actionLinks) {
        actionLinks = `
            <p class="modal-note">
                Link repository atau demo akan ditambahkan setelah tersedia.
            </p>
        `;
    }

    modalActions.innerHTML = actionLinks;

    projectModal.classList.add("open");
    projectModal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
}

function closeProjectModal() {
    projectModal.classList.remove("open");
    projectModal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
}

projectsGrid.addEventListener("click", event => {
    const button = event.target.closest("[data-project-id]");

    if (!button) return;

    openProjectModal(button.dataset.projectId);
});

modalClose.addEventListener("click", closeProjectModal);

projectModal.addEventListener("click", event => {
    if (event.target === projectModal) {
        closeProjectModal();
    }
});

document.addEventListener("keydown", event => {
    if (event.key === "Escape") {
        closeProjectModal();
    }
});

/*
|--------------------------------------------------------------------------
| MOBILE NAVIGATION
|--------------------------------------------------------------------------
*/

const menuToggle = document.getElementById("menuToggle");
const navMenu = document.getElementById("navMenu");

menuToggle.addEventListener("click", () => {
    navMenu.classList.toggle("open");

    menuToggle.textContent = navMenu.classList.contains("open")
        ? "×"
        : "☰";
});

navMenu.querySelectorAll("a").forEach(link => {
    link.addEventListener("click", () => {
        navMenu.classList.remove("open");
        menuToggle.textContent = "☰";
    });
});

/*
|--------------------------------------------------------------------------
| SCROLL REVEAL
|--------------------------------------------------------------------------
*/

const revealElements = document.querySelectorAll(".reveal");

if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");
                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12
    });

    revealElements.forEach(element => {
        revealObserver.observe(element);
    });
} else {
    revealElements.forEach(element => {
        element.classList.add("visible");
    });
}

/*
|--------------------------------------------------------------------------
| SKILL BAR ANIMATION
|--------------------------------------------------------------------------
*/

const skillFills = document.querySelectorAll(".skill-fill");

if ("IntersectionObserver" in window) {
    const skillObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.width = entry.target.dataset.width;
                skillObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.3
    });

    skillFills.forEach(skill => {
        skillObserver.observe(skill);
    });
} else {
    skillFills.forEach(skill => {
        skill.style.width = skill.dataset.width;
    });
}