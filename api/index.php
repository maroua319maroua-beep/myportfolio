<?php
// 1. Grouping: Koul 'item' fih l-code wel PDF dyalo
$workshops = [
    ["title" => "Exercice 1", "atelier" => "1", "code" => "exercice1.php", "pdf" => "Rapport Exercice1.pdf"],
    ["title" => "Exercice 2", "atelier" => "1", "code" => "exercice2.php", "pdf" => "Rapport Exercice2.pdf"],
    ["title" => "TD 1", "atelier" => "1", "code" => "td1_Atelier1.php", "pdf" => "Rapport TD1.pdf"],
    ["title" => "TD 2", "atelier" => "1", "code" => "td2_Atelier1.php", "pdf" => "Rapport TD2.pdf"],
    ["title" => "TD 3", "atelier" => "1", "code" => "td3_Atelier1.php", "pdf" => "Rapport TD3.pdf"],
    ["title" => "TD 4", "atelier" => "1", "code" => "td4_Atelier1.php", "pdf" => "Rapport TD4.pdf"],
    ["title" => "TD 5", "atelier" => "1", "code" => "td5_Atelier1.php", "pdf" => "Rapport TD5.pdf"],
    ["title" => "TD 6", "atelier" => "1", "code" => "td6_Atelier1.php", "pdf" => "Rapport TD6.pdf"],
    ["title" => "TD 7", "atelier" => "1", "code" => "td7_Atelier1.php", "pdf" => "Rapport TD7.pdf"],
    ["title" => "TD 8", "atelier" => "1", "code" => "td8_Atelier1.php", "pdf" => "Rapport TD8.pdf"],
    ["title" => "TD 9", "atelier" => "1", "code" => "td9_Atelier1.php", "pdf" => "Rapport TD9.pdf"],
    ["title" => "TD 10", "atelier" => "1", "code" => "td10_Atelier1.php", "pdf" => "Rapport TD10.pdf"],
    ["title" => "TD 11", "atelier" => "1", "code" => "td11_Atelier1.php", "pdf" => "Rapport TD11.pdf"],
    ["title" => "TD 12", "atelier" => "1", "code" => "td12_Atelier1.php", "pdf" => "Rapport TD12.pdf"],
    ["title" => "TD 13", "atelier" => "1", "code" => "td13_Atelier1.php", "pdf" => "Rapport TD13.pdf"],
    ["title" => "Exercice 3", "atelier" => "2", "code" => "exercice3.php", "pdf" => "Rapport Exercice3.pdf"],
    ["title" => "Exercice 4", "atelier" => "2", "code" => "exercice4.php", "pdf" => "Rapport Exercice4.pdf"],
    ["title" => "Exercice 5", "atelier" => "3", "code" => "exercice5.php", "pdf" => "Rapport Exercice5.pdf"],
    ["title" => "Exercice 6", "atelier" => "3", "code" => "exercice6.php", "pdf" => "Rapport Exercice6.pdf"],
    ["title" => "Exercice 7", "atelier" => "4", "code" => "https://github.com/marouakana/atelier4.git", "pdf" => "Rapport Exercice7.pdf"],
    ["title" => "Exercice 8", "atelier" => "5", "code" => "https://github.com/marouakana/atelier5.git", "pdf" => "Rapport Exercice81.pdf"],
    ["title" => "Exercice 9", "atelier" => "6", "code" => "https://github.com/marouakana/atelier5.git", "pdf" => "Rapport Exercice91.pdf"],
    ["title" => "Exercice 10", "atelier" => "6", "code" => "https://github.com/marouakana/atelier6.git", "pdf" => "Rapport Exercice101.pdf"],
    ["title" => "Exercice 11", "atelier" => "6", "code" => "https://github.com/marouakana/atelier6.git", "pdf" => "Rapport Exercice111.pdf"],
    ["title" => "Exercice 12", "atelier" => "6", "code" => "https://github.com/marouakana/atelier6.git", "pdf" => "Rapport Exercice121.pdf"],
    ["title" => "Exercice 13", "atelier" => "6", "code" => "https://github.com/marouakana/atelier6.git", "pdf" => "Rapport Exercice131.pdf"],
    ["title" => "Exercice 14", "atelier" => "7", "code" => "https://github.com/marouakana/atelier7.git", "pdf" => "Rapport Exercice141.pdf"],
    ["title" => "Exercice 15", "atelier" => "8", "code" => "https://github.com/marouakana/atelier8.git", "pdf" => "Rapport Exercice151.pdf"],
    ["title" => "bag store", "atelier" => "store", "code" => "https://github.com/marouakana/electro_maroua.git", "pdf" => "Rapport de store.pdf"],
    ["title" => "Exercice 16", "atelier" => "9", "code" => "https://github.com/marouakana/atelier9.git", "pdf" => "Rapport Exercice16.pdf"],
    ["title" => "Exercice 17", "atelier" => "10", "code" => "https://github.com/marouakana/atelier10.git", "pdf" => "Rapport Exercice17.pdf"],
    ["title" => "Exercice 18", "atelier" => "11", "code" => "https://github.com/marouakana/atelier11.git", "pdf" => "At11.pdf"],
    ["title" => "Exercice 19", "atelier" => "12", "code" => "https://github.com/marouakana/atelier-12.git", "pdf" => "At12.pdf"],
    ["title" => "Exercice 20", "atelier" => "13", "code" => "https://github.com/marouakana/atelier13.git", "pdf" => "At13.pdf"],
    ["title" => "burgerStore", "atelier" => "14", "code" => "https://github.com/marouakana/atelierBurger.git", "pdf" => "burger_code (1).pdf"],
    ["title" => "Exercice 21", "atelier" => "15", "code" => "https://github.com/marouakana/atelier15.git", "pdf" => "At15.pdf"]
];

$skills = [
    "HTML" => "91%", "CSS" => "85%", "Bootstrap" => "69%",
    "JS" => "58%", "PHP" => "70%", "Python" => "69%"
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maroua Kana | Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-main: #0B0F19;         /* Dark sleek space blue/black */
            --bg-card: #151B2C;         /* Slightly lighter container color */
            --accent-green: #00F5A0;    /* Vibrant Cyber Mint/Neon Green */
            --accent-blue: #00D9F5;     /* Electric Blue for gradients */
            --text-main: #F3F4F6;       /* White gray text */
            --text-muted: #9CA3AF;     /* Smooth gray for secondary text */
            --pdf-accent: #EF4444;     /* Sleek Red for PDFs */
        }

        * {
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            margin: 0;
            scroll-behavior: smooth;
        }

        /* Navigation Grid */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background-color: rgba(11, 15, 25, 0.85);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .logo { 
            font-size: 1.4rem; 
            font-weight: 700; 
            letter-spacing: -0.5px;
        }
        .logo span { 
            background: linear-gradient(135deg, var(--accent-green), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        nav ul { list-style: none; display: flex; gap: 15px; margin: 0; align-items: center; }
        nav ul li a { 
            text-decoration: none; 
            color: var(--text-muted); 
            padding: 8px 16px;
            font-weight: 500;
            font-size: 0.95rem;
            border-radius: 6px;
        }

        nav ul li a:hover {
            color: var(--text-main);
        }

        nav ul li a.active {
            background: rgba(0, 245, 160, 0.1);
            color: var(--accent-green);
        }

        .lang-btn {
            background: linear-gradient(135deg, var(--accent-green), var(--accent-blue));
            border: none;
            color: #000;
            padding: 6px 14px;
            cursor: pointer;
            border-radius: 6px;
            font-weight: 600;
        }
        .lang-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 245, 160, 0.3);
        }

        /* Hero Section */
        #home {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 100px 8%;
            min-height: 80vh;
            gap: 40px;
        }

        .hero-content { max-width: 600px; }
        .hero-content h1 { 
            font-size: 4rem; 
            margin: 0; 
            font-weight: 800;
            letter-spacing: -1.5px;
            line-height: 1.1;
        }
        .hero-content h2 { 
            background: linear-gradient(135deg, var(--accent-green), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2rem; 
            margin: 15px 0; 
            font-weight: 700;
        }
        .hero-content p { color: var(--text-muted); font-size: 1.1rem; line-height: 1.6; margin-bottom: 35px; }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-green), var(--accent-blue));
            color: #010610;
            padding: 14px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            font-size: 1rem;
            box-shadow: 0 4px 20px rgba(0, 245, 160, 0.2);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(0, 245, 160, 0.4);
        }

        .hero-image {
            position: relative;
        }
        .hero-image img { 
            width: 320px; 
            height: 320px;
            object-fit: cover;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            border: 4px solid var(--accent-green);
            animation: morphing 8s infinite ease-in-out;
            background: var(--bg-card);
        }

        @keyframes morphing {
            0% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
            50% { border-radius: 70% 30% 30% 70% / 70% 70% 30% 30%; }
            100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
        }

        /* Skills Graphic Layout */
        section { padding: 80px 8%; }
        .section-title { 
            text-align: center; 
            margin-bottom: 50px; 
            font-size: 2.2rem; 
            font-weight: 800;
            letter-spacing: -1px;
        }
        .skills-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 25px; justify-content: center; }
        .skill-item { 
            background: var(--bg-card);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.03);
            text-align: center; 
        }
        .skill-item:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 245, 160, 0.3);
        }
        .circle {
            width: 70px; height: 70px;
            border: 3px solid var(--accent-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin: 0 auto 15px auto;
            color: var(--accent-green);
            background: rgba(0, 245, 160, 0.03);
            font-size: 1.1rem;
        }

        /* Projects Category Tabs */
        #projects-area { display: none; background: #080C14; border-top: 1px solid rgba(255, 255, 255, 0.02); }
        .cat-cards-container { display: flex; justify-content: center; gap: 30px; margin-bottom: 50px; }
        .cat-card {
            background: var(--bg-card);
            padding: 30px 40px;
            border-radius: 16px;
            width: 280px;
            text-align: center;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .cat-card h3 { margin: 0 0 8px 0; font-size: 1.4rem; font-weight: 700; }
        .cat-card p { margin: 0; color: var(--text-muted); font-size: 0.95rem; }
        .cat-card:hover { 
            border-color: var(--accent-green); 
            transform: translateY(-5px); 
            box-shadow: 0 10px 30px rgba(0, 245, 160, 0.1);
        }

        /* Items Dashboard Design */
        #workshops-list, #real-projects-list { display: none; }
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .item-box {
            background: var(--bg-card);
            padding: 25px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.04);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .item-box:hover {
            border-color: rgba(0, 217, 245, 0.3);
            transform: scale(1.02);
        }

        .item-box h4 { margin: 12px 0; font-size: 1.25rem; font-weight: 600; color: var(--text-main); }
        .item-box .atelier-tag { 
            color: var(--accent-blue); 
            font-size: 0.75rem; 
            font-weight: 700; 
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(0, 217, 245, 0.08);
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
        }

        .btn-group { display: flex; gap: 12px; margin-top: 25px; }
        .btn-link {
            flex: 1;
            padding: 11px;
            text-align: center;
            text-decoration: none;
            font-size: 0.85rem;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-code { 
            background: #1F2937; 
            color: var(--text-main); 
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .btn-code:hover { background: #374151; color: var(--accent-green); }
        
        .btn-pdf { 
            background: rgba(239, 68, 68, 0.1); 
            color: #F87171; 
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
        .btn-pdf:hover { 
            background: var(--pdf-accent); 
            color: white; 
        }

        /* Contacts & Footer Grid */
        .contact { text-align: center; }
        .social-icons { display: flex; justify-content: center; gap: 20px; margin-top: 20px; }
        .social-icons a {
            background: var(--bg-card);
            padding: 15px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .social-icons a:hover {
            border-color: var(--accent-green);
            transform: translateY(-4px);
        }
        .social-icons img { width: 24px; height: 24px; filter: invert(1); }

        footer {
            text-align: center; 
            padding: 40px; 
            color: var(--text-muted);
            font-size: 0.9rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo">MAROUA <span>KANA</span></div>
        <ul>
            <li><a href="#home" class="nav-link active">Home</a></li>
            <li><a href="#skills" class="nav-link">Skills</a></li>
            <li><a href="#projects-area" id="projects-nav" class="nav-link">Projects</a></li>
            <li><a href="#contact" class="nav-link">Contact</a></li>
            <li><button class="lang-btn" onclick="toggleLanguage()">FR / EN</button></li>
        </ul>
    </nav>

    <section id="home">
        <div class="hero-content">
            <h1 id="hero-title">MAROUA KANA</h1>
            <h2 id="hero-subtitle">IT Student & Developer</h2>
            <p id="hero-desc">I’m MAROUA KANA, an IT student at ISMONTIC Tangier. I am passionate about learning web application development technologies and building modern user-friendly solutions.</p>
            <button class="btn-primary" onclick="revealProjects()" id="btn-view">View my projects</button>
        </div>
        <div class="hero-image">
            <img src="../public/profile.jpeg" alt="Maroua Kana">
        </div>
    </section>

    <section id="skills">
        <h3 class="section-title" id="skills-title">MY SKILLS</h3>
        <div class="skills-grid">
            <?php foreach($skills as $name => $percentage): ?>
            <div class="skill-item">
                <div class="circle"><?php echo $percentage; ?></div>
                <p><?php echo $name; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="projects-area">
        <h3 class="section-title" id="proj-area-title">MY WORK</h3>
        
        <div class="cat-cards-container">
            <div class="cat-card" onclick="toggleCategory('workshops')">
                <h3 id="cat-workshops">Workshops</h3>
                <p id="cat-workshops-p">Exercises & Tutorials</p>
            </div>
            <div class="cat-card" onclick="toggleCategory('real-projects')">
                <h3 id="cat-real">Projects</h3>
                <p id="cat-real-p">Professional Applications</p>
            </div>
        </div>

        <div id="workshops-list">
            <div class="items-grid">
                <?php foreach($workshops as $w): ?>
                <div class="item-box">
                    <div>
                        <span class="atelier-tag">Atelier <?php echo $w['atelier']; ?></span>
                        <h4><?php echo $w['title']; ?></h4>
                    </div>
                    
                    <div class="btn-group">
                        <a href="<?php echo $w['code']; ?>" class="btn-link btn-code" target="_blank">Source Code</a>
                        <a href="<?php echo $w['pdf']; ?>" class="btn-link btn-pdf" target="_blank">PDF Report</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div id="real-projects-list">
            <div class="items-grid">
                <div class="item-box">
                    <span class="atelier-tag">Professional Project</span>
                    <h4>Bag Store</h4>
                    <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.5;">Full stack PHP platform with WhatsApp order integration.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="contact" id="contact">
        <h3 class="section-title" id="contact-title">CONTACT ME</h3>
        <div class="social-icons">
            <a href="#" aria-label="WhatsApp"><img src="../public/black whatsapp.png" alt="WA"></a>
            <a href="#" aria-label="LinkedIn"><img src="../public/télécharger (1).webp" alt="LinkedIn"></a>
            <a href="#" aria-label="GitHub"><img src="../public/télécharger.webp" alt="GitHub"></a>
            <a href="#" aria-label="Email"><img src="../public/télécharger (2).webp" alt="Email"></a>
        </div>
    </section>

    <footer>
        &copy; 2026 Maroua Kana Portfolio. All rights reserved.
    </footer>

    <script>
        let currentLang = 'EN';
        const translations = {
            'FR': {
                'hero-subtitle': 'Étudiante en IT & Développeuse',
                'hero-desc': 'Je suis Maroua Kana, étudiante en informatique à ISMONTIC Tanger. Passionnée par le développement d\'applications web et la création de solutions modernes.',
                'btn-view': 'Voir mes projets',
                'skills-title': 'MES COMPÉTENCES',
                'proj-area-title': 'MON TRAVAIL',
                'cat-workshops': 'Ateliers',
                'cat-workshops-p': 'Exercices & TDs',
                'cat-real': 'Projets',
                'cat-real-p': 'Applications Professionnelles',
                'contact-title': 'CONTACTEZ-MOI'
            },
            'EN': {
                'hero-subtitle': 'IT Student & Developer',
                'hero-desc': 'I’m MAROUA KANA, an IT student at ISMONTIC Tangier. I am passionate about learning web application development technologies and building modern user-friendly solutions.',
                'btn-view': 'View my projects',
                'skills-title': 'MY SKILLS',
                'proj-area-title': 'MY WORK',
                'cat-workshops': 'Workshops',
                'cat-workshops-p': 'Exercises & Tutorials',
                'cat-real': 'Projects',
                'cat-real-p': 'Professional Applications',
                'contact-title': 'CONTACT ME'
            }
        };

        function toggleLanguage() {
            currentLang = currentLang === 'EN' ? 'FR' : 'EN';
            for (let id in translations[currentLang]) {
                const el = document.getElementById(id);
                if(el) el.innerText = translations[currentLang][id];
            }
        }

        function revealProjects() {
            const area = document.getElementById('projects-area');
            area.style.display = 'block';
            location.href = '#projects-area';
            document.getElementById('projects-nav').classList.add('active');
        }

        function toggleCategory(cat) {
            document.getElementById('workshops-list').style.display = (cat === 'workshops') ? 'block' : 'none';
            document.getElementById('real-projects-list').style.display = (cat === 'real-projects') ? 'block' : 'none';
        }
    </script>
</body>
</html>