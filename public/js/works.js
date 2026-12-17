const projects = {
    skintopia: {
        title: 'Skintopia',
        label: 'Mobile App',
        role: 'UI/UX',
        duration: '2024',
        image: '/image/skintopia_logo.png',
        description: 'AI skincare assistant that helps users understand their skin condition, ingredient labels, and daily skincare routines.',
        problem: 'Users often feel overwhelmed when reading skincare ingredients and struggle to choose products that match their skin needs.',
        methods: ['Research','Align','Build','Testing','Feedback'],
        figmaUrl: 'https://www.figma.com/proto/wIk0ZSIFydvLri9RcU7L7G/skintopia?node-id=1-2&starting-point-node-id=1%3A2',
        wireframes: [
            ['/image/skintopia1.png', 'Wireframe 1'],
            ['/image/skintopia2.png', 'Wireframe 2'],
            ['/image/skintopia3.png', 'Wireframe 3'],
            ['/image/skintopia4.png', 'Wireframe 4'],
            ['/image/skintopia5.png', 'Wireframe 5'],
            ['/image/skintopia6.png', 'Wireframe 6'],
            ['/image/skintopia7.png', 'Wireframe 7'],
            ['/image/skintopia8.png', 'Wireframe 8']
        ]
    },

    CleanEra: {
        title: 'CleanEra',
        label: 'Mobile App',   
        role: 'UI/UX',
        duration: '2025',
        image: '/image/cleanera_logo.png',
        description: 'Sustainable lifestyle app that tracks users’ eco-friendly habits, provides tips for reducing carbon footprint, and rewards green actions.',
        problem: 'Many people want to live sustainably but lack guidance and motivation to maintain eco-friendly habits.',
        methods: ['Research','Align','Build','Testing','Feedback'],
        figmaUrl: 'https://www.figma.com/proto/sj96s0tiXuuhUWWACX9xM4/CleanEra?node-id=1-1110&t=RSVmRW24rXGu0Mky-0&scaling=scale-down&content-scaling=fixed&page-id=0%3A1&starting-point-node-id=1%3A1110',
        wireframes: [
            ['/image/cleanera1 (1).png', 'Wireframe 1'],
            ['/image/cleanera1 (2).png', 'Wireframe 2'],
            ['/image/cleanera1 (3).png', 'Wireframe 3'],
            ['/image/cleanera1 (4).png', 'Wireframe 4'],
            ['/image/cleanera1 (5).png', 'Wireframe 5'],        
            ['/image/cleanera1 (6).png', 'Wireframe 6'],
        ]
    },

    BinGo: {
        title: 'BinGo!',
        label: 'Mobile App',   
        role: 'UI/UX',
        duration: '2026',
        image: '/image/bingo_logo.png',
        description: 'Gamified waste management app that encourages users to sort and recycle their trash through interactive challenges and rewards.',
        problem: 'Many people are unaware of proper waste sorting practices, leading to increased pollution and environmental harm.',
        methods: ['Research','Align','Build','Testing','Feedback'],
        figmaUrl: 'https://www.figma.com/proto/7MdaFgrPM566DorpH0vxcg/3337240093_Poppy-Novita_Hi-Fi-BinGO?node-id=3-3&t=RSVmRW24rXGu0Mky-0&scaling=scale-down&content-scaling=fixed&page-id=0%3A1&starting-point-node-id=135%3A740',
        wireframes: [
            ['/image/Login page.png', 'Wireframe 1'],
            ['/image/homepage.png', 'Wireframe 2'],
            ['/image/detail.png', 'Wireframe 3'],
            ['/image/laporan.png', 'Wireframe 4'],
            ['/image/riwayar.png', 'Wireframe 5'],
            ['/image/detailRiwayat.png', 'Wireframe 6'],
        ]
    },


    lostfound: {
        title: 'Lost & Found FT UNTIRTA',
        label: 'Website Application',
        role: 'Web Development',
        duration: '2026',
        frame: 'web',
        image: '/image/lofo_logo.png',
        description: 'Campus web platform that centralizes lost-item reports and helps users submit and verify safe item claims.',
        problem: 'Lost items are scattered across WhatsApp groups, Instagram accounts, and physical notice boards, so students have difficulty finding or claiming items.',
        methods: ['Field Observation','User Interview','User Flow','Wireframe','Prototype','Usability Testing'],
        websiteUrl: 'https://lostandfound.wasmer.dev/',
        wireframes: [
            ['/image/lofo1.png', 'Wireframe 1'],
            ['/image/lofo2.png', 'Wireframe 2'],
            ['/image/lofo3.png', 'Wireframe 3'],
            ['/image/lofo4.png', 'Wireframe 4'],
        ]
    },
    
};

const panel = document.querySelector('#work-panel');
const tabsContainer = document.querySelector('.work-tabs');

function renderWireframes(project) {
    if (!project.wireframes.length) {
        return `
            <div class="wireframe-empty">
                <span class="wireframe-empty-icon">▧</span>
                <strong>Wireframe UI akan ditampilkan di sini</strong>
                <small>Tambah gambar melalui array <code>wireframes</code> pada proyek ini.</small>
            </div>`;
    }

    const frameClass = project.frame ? `${project.frame}-frame` : 'adaptive-frame';
    return `
        <div class="wireframe-carousel ${frameClass}" aria-label="${project.title} wireframe screens">
            <div class="wireframe-track">
                ${project.wireframes.map(([image, name], index) => `
                    <figure class="wireframe-slide" data-slide="${index}" ${index === 0 ? 'aria-hidden="false"' : 'aria-hidden="true"'}>
                        <img src="${image}" alt="${project.title} - ${name}" loading="lazy">
                        <figcaption>${name}</figcaption>
                    </figure>`).join('')}
            </div>
            <button class="carousel-arrow carousel-prev" type="button" aria-label="Wireframe sebelumnya">‹</button>
            <button class="carousel-arrow carousel-next" type="button" aria-label="Wireframe selanjutnya">›</button>
            <div class="carousel-footer">
                <span class="carousel-counter">1 / ${project.wireframes.length}</span>
                <div class="carousel-dots" aria-label="Pilih wireframe">
                    ${project.wireframes.map(([, name], index) => `
                        <button type="button" class="carousel-dot${index === 0 ? ' active' : ''}" data-slide="${index}" aria-label="Lihat ${name}" ${index === 0 ? 'aria-current="true"' : ''}></button>`).join('')}
                </div>
            </div>
        </div>`;
}

function bindWireframeCarousel() {
    const carousel = document.querySelector('.wireframe-carousel');
    if (!carousel) return;

    const slides = [...carousel.querySelectorAll('.wireframe-slide')];
    const dots = [...carousel.querySelectorAll('.carousel-dot')];
    const counter = carousel.querySelector('.carousel-counter');
    let currentSlide = 0;
    let touchStartX = 0;

    function showSlide(index) {
        currentSlide = (index + slides.length) % slides.length;
        carousel.querySelector('.wireframe-track').style.transform = `translateX(-${currentSlide * 100}%)`;
        slides.forEach((slide, slideIndex) => {
            slide.setAttribute('aria-hidden', String(slideIndex !== currentSlide));
        });
        dots.forEach((dot, dotIndex) => {
            dot.classList.toggle('active', dotIndex === currentSlide);
            if (dotIndex === currentSlide) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
        counter.textContent = `${currentSlide + 1} / ${slides.length}`;
    }

    carousel.querySelector('.carousel-prev').addEventListener('click', () => showSlide(currentSlide - 1));
    carousel.querySelector('.carousel-next').addEventListener('click', () => showSlide(currentSlide + 1));
    dots.forEach(dot => dot.addEventListener('click', () => showSlide(Number(dot.dataset.slide))));

    carousel.addEventListener('touchstart', event => {
        touchStartX = event.changedTouches[0].screenX;
    }, { passive: true });
    carousel.addEventListener('touchend', event => {
        const distance = event.changedTouches[0].screenX - touchStartX;
        if (Math.abs(distance) > 45) showSlide(currentSlide + (distance < 0 ? 1 : -1));
    }, { passive: true });

    carousel.addEventListener('keydown', event => {
        if (event.key === 'ArrowLeft') showSlide(currentSlide - 1);
        if (event.key === 'ArrowRight') showSlide(currentSlide + 1);
    });
    carousel.setAttribute('tabindex', '0');
}

function renderProject(project) {
    const logo = project.image
        ? `<img class="project-logo" src="${project.image}" alt="${project.title} logo">`
        : '<div class="project-logo project-logo-placeholder" aria-hidden="true">LOGO</div>';

    const figmaButton = project.figmaUrl
        ? `<a class="figma-button" href="${project.figmaUrl}" target="_blank" rel="noopener noreferrer"><span>◆</span> View Figma Project <b>↗</b></a>`
        : '';

    const websiteButton = project.websiteUrl
        ? `<a class="website-button" href="${project.websiteUrl}" target="_blank" rel="noopener noreferrer"><span>◆</span> View Website <b>↗</b></a>`
        : '';

    const actionButton = websiteButton || figmaButton;

    return `
        <article class="case-study">
            <header class="case-header">
                ${logo}
                <div class="case-title">
                    <p class="label">${project.label}</p>
                    <h3>${project.title}</h3>
                    <p>${project.description}</p>
                </div>
                ${actionButton}
            </header>

            <div class="case-meta">
                <div><span class="label">TYPE</span><strong>${project.label}</strong></div>
                <div><span class="label">ROLE</span><strong>${project.role}</strong></div>
                <div><span class="label">YEAR</span><strong>${project.duration}</strong></div>
            </div>

            <div class="case-content">
                <div class="case-details">
                    <section>
                        <p class="label">01 · PROBLEM OVERVIEW</p>
                        <h4>Problem</h4>
                        <p>${project.problem}</p>
                    </section>
                    <section>
                        <p class="label">02 · METHOD</p>
                        <h4>Design Process</h4>
                        <div class="method-grid">
                            ${project.methods.map((method, index) => `
                                <div class="method-step">
                                    <span>${String(index + 1).padStart(2, '0')}</span>
                                    <strong>${method}</strong>
                                </div>`).join('')}
                        </div>
                    </section>
                </div>

                <section class="wireframe-panel">
                    <div class="wireframe-heading">
                        <div>
                            <p class="label">03 · WIREFRAME UI</p>
                            <h4>Interface Screens</h4>
                        </div>
                        <span>${project.wireframes.length} screens</span>
                    </div>
                    ${renderWireframes(project)}
                </section>
            </div>
        </article>`;
}

Object.entries(projects).forEach(([key, project], index) => {
    const tab = document.createElement('button');
    tab.type = 'button';
    tab.role = 'tab';
    tab.setAttribute('aria-selected', String(index === 0));
    tab.setAttribute('aria-controls', 'work-panel');
    tab.id = `tab-${key}`;
    tab.dataset.project = key;
    tab.textContent = `${String(index + 1).padStart(2, '0')} · ${project.title}`;
    tab.addEventListener('click', () => {
        tabsContainer.querySelectorAll('[role="tab"]').forEach(item => {
            item.setAttribute('aria-selected', String(item === tab));
        });
        panel.innerHTML = renderProject(project);
        bindWireframeCarousel();
    });
    tabsContainer.append(tab);
});

const projectCount = document.querySelector('.works .section-heading .pill');
if (projectCount) {
    projectCount.textContent = `${Object.keys(projects).length} FEATURED PROJECTS (2024–2026)`;
}

panel.innerHTML = renderProject(projects.skintopia);
bindWireframeCarousel();
