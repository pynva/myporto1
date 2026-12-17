<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FFF8E7">
    <title>Poppy Novita — UI/UX Designer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=Courier+Prime:wght@400;700&family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="nav-shell">
        <nav class="nav" aria-label="Primary navigation">
            <a class="brand" href="#home" aria-label="Poppy Novita home">PN<span>.</span></a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-links">Menu</button>
            <div class="nav-links" id="nav-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#works">Works</a>
                <a href="#experience">Experience</a>
                <a href="#achievement">Achievement</a>
                <a href="#contact">Contact</a>
            </div>
            <button class="theme-toggle" id="theme-toggle" type="button" aria-label="Switch to dark theme">
                <span class="theme-icon" aria-hidden="true">☀</span>
            </button>
        </nav>
    </header>

    <main id="main">
        <section class="section hero" id="home">
            <div class="hero-copy">
                <div class="hero-kicker"><span class="pill peach">★ UI/UX Designer</span><span class="handwriting coral">creative &amp; curious!</span></div>
                <h1>HELLO,<br>I'M <span>POPPY!</span></h1>
                <div class="chip-row">
                    <span class="skill-chip">▥ User Research</span>
                    <span class="skill-chip yellow">▣ Interface Craft</span>
                    <span class="skill-chip blue">● Prototyping</span>
                </div>
                <div class="welcome-card card">
                    <p class="label">WELCOME TO MY CREATIVE SPACE</p>
                    <p>Informatics student &amp; UI/UX designer crafting playful, thoughtful, and accessible web &amp; mobile experiences.</p>
                    <a class="arrow-link" href="#works">2024 — 2026<br><strong>Works →</strong></a>
                </div>
            </div>
            <div class="hero-art">
                <div class="polaroid hero-polaroid">
                    <span class="washi tape-top"></span>
                    {{-- Replace this placeholder with Poppy's portrait image. --}}
                    <img src="{{ asset('image/poppy1.jpeg') }}" alt="Poppy Novita">
                    <p>Hi, I'm Poppy!</p>
                </div>
                <div class="sticky-note hero-note">“Designing joyful, human-centered digital experiences.”</div>
            </div>
        </section>

        <section class="section about" id="about">
            <div class="about-photo">
                <div class="polaroid">
                    <span class="washi tape-corner"></span>
                    <img src="{{ asset('image/poppy.jpeg') }}" alt="Poppy working at a cafe">
                    <p class="handwriting">Nice to meet you!</p>
                </div>
                <div class="snapshot card blue-card">
                    <p class="label">QUICK SNAPSHOT ✦</p>
                    <div>📍 Jakarta, Indonesia</div><div>🎓 Informatics</div>
                    <div>💡 UI/UX Enthusiast</div><div>🍵 Matcha &amp; Sketch</div>
                </div>
            </div>
            <div class="about-content card">
                <span class="handwriting coral">Nice to meet you!</span>
                <h2>ABOUT POPPY</h2>
                <p>I'm <strong>Poppy Novita</strong>, an Informatics undergraduate student with a strong interest interest in Web Development passion for UI/UX design. Experienced in
                        web-based information systems using Laravel and designing user interfaced
                        and prototypes using Figma. Passionate about creating digital solutions that 
                        are not only functional but also intuitive, user-friendly, and visually appealing.</p>
                <div class="about-grid">
                    <article class="education-card card peach-card">
                        <p class="label">🎓 EDUCATION</p>
                        <h3>Universitas Sultan Ageng Tirtayasa</h3>
                        <p>Informatika  - S1                    (Semester 5)</p>
                    </article>
                    <article class="motto-card card green-card">
                        <p class="label">● DESIGN MOTTO</p>
                        <blockquote>“The most effective way to do it, is to do it”</blockquote>
                    </article>
                </div>
                <p class="label interest-label">♥ PERSONAL INTERESTS &amp; HOBBIES</p>
                <div class="hobby-row" id="hobbies">
                    <button type="button">Digital Sketching</button>
                    <button type="button">Scrapbook Journaling</button>
                    <button type="button">Social-interactions</button>
                    <button type="button">Watching Movies</button>
                    <button type="button">Lo-fi &amp; Kpop Playlists</button>
                </div>
            </div>
        </section>

        <section class="section skills" id="skills">
            <div class="section-heading">
                <div><span class="handwriting coral">What I bring to the table</span><h2>SKILLS &amp; TOOLS</h2></div>
                <span class="sticky-note small-note">End-to-end UX + UI workflow!</span>
            </div>
            <div class="skills-grid">
                <button class="skill-card card" type="button" data-detail="I uncover real pain points through interviews, empathy mapping, and usability testing."><span class="skill-number">01</span><span>🔍</span><strong>UX Research</strong><small>User interviews, empathy mapping, and usability testing to uncover real pain points.</small></button>
                <button class="skill-card card yellow-card" type="button" data-detail="I structure navigation and task flows so users can reach goals effortlessly."><span class="skill-number">02</span><span>🗺</span><strong>User Flow</strong><small>Information architecture and task flows that keep navigation effortless and goal-focused.</small></button>
                <button class="skill-card card" type="button" data-detail="I turn ideas into low-fidelity layouts for rapid iteration and early structural validation."><span class="skill-number">03</span><span>▧</span><strong>Wireframing</strong><small>Low-to-mid fidelity layouts for rapid iteration and early structural validation.</small></button>
                <button class="skill-card card peach-card" type="button" data-detail="I build expressive visual hierarchies with accessible color, typography, and reusable components."><span class="skill-number">04</span><span>🎨</span><strong>UI Design</strong><small>Accessible color systems, typography, and reusable components.</small></button>
                <button class="skill-card card blue-card" type="button" data-detail="I create interactive Figma flows and micro-interactions to test behavior realistically."><span class="skill-number">05</span><span>↯</span><strong>Prototyping</strong><small>Interactive Figma flows and micro-interactions that test realistic behavior.</small></button>
                <button class="skill-card card green-card" type="button" data-detail="I facilitate iterative, practical design cycles centered on real user needs."><span class="skill-number">06</span><span>🧠</span><strong>Design Thinking</strong><small>An iterative Empathize–Define–Ideate–Prototype–Test mindset tailored to real user needs.</small></button>
            </div>
            <div class="skill-detail card" id="skill-detail" aria-live="polite">Select a skill card to see how I use it.</div>
            <div class="tools-card card">
                <div><p class="label">▣ TOOLKIT</p><h3>TOOLS I USE DAILY</h3></div>
                <div class="tool-chips">
                    <span class="tool-chip">
                        <svg class="tool-logo figma-logo" viewBox="0 0 38 57" aria-hidden="true"><path fill="#0ACF83" d="M19 28.5A9.5 9.5 0 1 1 19 47.5v-19Z"/><path fill="#A259FF" d="M0 47.5A9.5 9.5 0 0 0 9.5 57H19V47.5H9.5A9.5 9.5 0 0 0 0 47.5Z"/><path fill="#F24E1E" d="M19 0H9.5a9.5 9.5 0 0 0 0 19H19V0Z"/><path fill="#FF7262" d="M19 19H9.5a9.5 9.5 0 0 0 0 19H19V19Z"/><circle fill="#1ABCFE" cx="28.5" cy="28.5" r="9.5"/></svg>
                        <strong>Figma</strong>
                    </span>
                    <span class="tool-chip">
                        <img class="tool-logo" src="{{ asset('image/Canva-icon.png') }}" alt="" aria-hidden="true">
                        <strong>Canva</strong>
                    </span>
                    <span class="tool-chip">
                        <img class="tool-logo" src="{{ asset('image/whimsical_logo.jpeg') }}" alt="" aria-hidden="true">
                        <strong>Whimsical</strong>
                    </span>
                    <span class="tool-chip">
                        <img class="tool-logo" src="{{ asset('image/laragon-logo-png-svg.webp') }}" alt="" aria-hidden="true">
                        <strong>Laragon</strong>
                    </span>
                    <span class="tool-chip">
                        <img class="tool-logo" src="{{ asset('image/vscode.png') }}" alt="" aria-hidden="true">
                        <strong>Visual Studio Code</strong>
                    </span>
                    <span class="tool-chip">
                        <svg class="tool-logo" viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="#24292F"/><path d="M24 11c-7.2 0-13 5.8-13 13 0 5.7 3.7 10.6 8.9 12.3.7.1.9-.3.9-.7v-2.5c-3.6.8-4.4-1.5-4.4-1.5-.6-1.5-1.4-1.9-1.4-1.9-1.2-.8.1-.8.1-.8 1.3.1 2 1.3 2 1.3 1.2 2 3.1 1.4 3.8 1.1.1-.8.5-1.4.8-1.7-2.9-.3-5.9-1.4-5.9-6.3 0-1.4.5-2.5 1.3-3.4-.1-.3-.6-1.6.1-3.4 0 0 1.1-.3 3.5 1.3a12 12 0 0 1 6.4 0c2.4-1.6 3.5-1.3 3.5-1.3.7 1.8.2 3.1.1 3.4.8.9 1.3 2 1.3 3.4 0 4.9-3 6-5.9 6.3.5.4.9 1.2.9 2.5v3.7c0 .4.2.8.9.7A13 13 0 0 0 24 11Z" fill="#FFF"/></svg>
                        <strong>GitHub</strong>
                    </span>
                    <span class="tool-chip">
                        <img class="tool-logo" src="{{ asset('image/mysqlworkbench_93532.webp') }}" alt="" aria-hidden="true">
                        <strong>MySQL Workbench</strong>
                    </span>
                </div>
            </div>
        </section>

        @include('partials.works')

        <section class="section experience" id="experience">
            <div class="section-heading">
                <div><span class="handwriting coral">Where I've grown &amp; contributed</span><h2>EXPERIENCE</h2></div>
                <span class="pill yellow">2024 – 2026 TIMELINE</span>
            </div>
            <div class="experience-columns">
                <div class="experience-column">
                    <div class="experience-column-heading">
                        <span class="pill peach">01 · ORGANISASI</span>
                        <span class="handwriting coral">Campus involvement</span>
                    </div>
                    <div class="experience-list">
                        <article class="experience-card card blue-card">
                            <div><span class="year-pill">2025-2026</span><span class="label">ORGANIZATION</span></div>
                            <h3>Himpunan Mahasiswa Informatika Untirta (HMIF)</h3>
                            <h4>Staff Research and Development (RnD)</h4>
                            <p>Led research initiatives and development projects to enhance the student experience and promote innovation within the Informatics department.</p>
                        </article>
                    </div>
                </div>
                <div class="experience-column">
                    <div class="experience-column-heading">
                        <span class="pill green">02 · KERJA</span>
                        <span class="handwriting coral">Professional experience</span>
                    </div>
                    <div class="experience-list">
                        <article class="experience-card card">
                            <div><span class="year-pill">August 2026</span><span class="label">Internship</span></div>
                            <h3>PT PLN Indonesia Power Suralaya</h3>
                            <p>I was involved in developing a web-based inventory management system using PHP, Laravel, MySQL, and Laragon. My responsibilities included developing master data modules to manage inventory and employee records, implementing an item borrowing feature, creating borrowing activity charts, and conducting Black-box Testing to ensure the system functioned properly. I also occasionally assisted with IT support tasks, such as troubleshooting technical issues and providing basic technical assistance under the guidance of my mentor.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="section achievement" id="achievement">
            <div class="section-heading">
                <div><span class="handwriting coral">Milestones I'm proud of</span><h2>ACHIEVEMENT</h2></div>
                <span class="pill peach">2024 – 2026</span>
            </div>
            <div class="achievement-grid">
                <article class="achievement-card card yellow-card">
                    <span class="achievement-icon">★</span>
                    <span class="label">ACHIEVEMENT</span>
                    <h3>1st Place – HealTech UI/UX Design Competition </h3>
                    <p>Won first place by developing Skintopia, a user-centered skincare application designed to help users understand their skin conditions, identify suitable skincare products, and make informed skincare decisions through an intuitive and personalized user experience.</p>
                </article>
            </div>
        </section>

        <section class="section contact" id="contact">
            <span class="contact-orb orb-left"></span><span class="contact-orb orb-right"></span>
            <span class="pill peach">✨ Open for UI/UX or Web Development internships &amp; collaborations</span>
            <h2>LET'S WORK<br>TOGETHER!</h2>
            <p class="handwriting">Thank you for flipping through my scrapbook portfolio ♥</p>
            <div class="contact-card card">
                <button type="button" class="copy-card" data-copy="poppynovitaa27@gmail.com"><span class="label">EMAIL</span><strong>poppynovitaa27@gmail.com</strong></button>
                <button type="button" class="copy-card" data-copy="https://github.com/pynva"><span class="label">GITHUB</span><strong>github.com/pynva</strong></button>
                <button type="button" class="copy-card" data-copy="www.linkedin.com/in/poppynovita27"><span class="label">LINKEDIN</span><strong>linkedin.com/in/poppynovita</strong></button>
                <button type="button" class="copy-card" data-copy="Jakarta, Indonesia"><span class="label">LOCATION</span><strong>Jakarta, Indonesia</strong></button>
            </div>
        </section>
    </main>

    <div class="toast" id="toast" role="status" aria-live="polite">Copied to clipboard!</div>
    <script src="{{ asset('js/works.js') }}" defer></script>
    <script src="{{ asset('js/portfolio.js') }}" defer></script>
</body>
</html>
