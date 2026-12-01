<?php
$site = [
  'name' => 'Eidle Abdiqani Hussein',
  'headline' => 'IT Student | Networking & Digital Technology Enthusiast',
  'tagline' => 'Exploring Technology. Building Skills. Creating Digital Solutions.',
  'location' => 'Somalia',
  'email' => 'eidleabdiqanihuusein@gmail.com',
  'phone' => '+252905641628',
  'github' => 'https://github.com/eidleabdiqanihussein-ctrl',
  'linkedin' => 'https://www.linkedin.com/in/eidle-abdiqani-hussein-204293422/'
];
$skills = [
 ['Computer Networking','Intermediate','Hands-on learning in network fundamentals and configuration.'],
 ['Cisco Packet Tracer','Practical labs','Network simulations and configuration practice.'],
 ['Adobe Photoshop','Intermediate','Graphic editing and creative visual work.'],
 ['Artificial Intelligence Tools','Intermediate','Using AI tools to support creative and learning workflows.'],
 ['Electrical Technology','Intermediate','Foundational practical electrical technology skills.'],
 ['PHP','Practical skills','Building and learning server-side web functionality.'],
 ['MySQL','Fundamentals','Database design, queries and project practice.'],
 ['HTML, CSS & JavaScript','Learning & practice','Building responsive web interfaces and interactions.'],
 ['Windows 10 & 11','Practical skills','Operating system setup, configuration and support.'],
 ['Cloud Computing','Beginner','Learning cloud concepts and service models.'],
 ['Office Management','Working knowledge','Organizing digital and administrative tasks.'],
 ['Public Speaking','Developing','Communication and presentation practice.']
];
$projects = [
 ['Cisco Packet Tracer Networking Labs','Network simulations and configuration exercises. Add verified lab screenshots, topology details and notes.','Networking',''],
 ['PHP & MySQL Projects','Web development practice using PHP and relational databases. Add repository links and working demos.','Development',''],
 ['AI-Generated Creative Designs','Selected AI-assisted creative experiments. Add original outputs and tool details.','Creative technology',''],
 ['Graphic Design & Photoshop','A collection of graphic design and image-editing work. Add portfolio images.','Design',''],
 ['GitHub Projects','Explore public code, experiments and learning repositories on GitHub.','Code','https://github.com/eidleabdiqanihussein-ctrl'],
 ['Cloud Computing Learning Projects','Learning exercises exploring cloud concepts and deployment. Add project evidence as it becomes available.','Cloud','']
];
$services = [
 ['Basic Network Setup & Configuration','Entry-level setup, device configuration and troubleshooting within current skills.','network'],
 ['Cisco Packet Tracer Network Design','Create and explain simulated network topologies for learning and planning.','network'],
 ['Graphic Design & Photoshop Editing','Basic visual design, image editing and creative assets.','design'],
 ['AI-Assisted Creative Content','Support for creative concepts and content using AI tools.','sparkles'],
 ['Basic PHP & MySQL Website Development','Simple database-driven websites and learning projects.','code'],
 ['Computer & Windows Support','Basic Windows setup, software and computer support.','monitor'],
 ['Basic Electrical Technology','Only basic tasks within demonstrated training and competence.','zap']
];
$education = 'University student studying Information Technology. Add your institution, program details and expected graduation date here.';
$goals = ['Strengthen practical networking and troubleshooting skills','Build a stronger portfolio of real, documented projects','Develop professional experience in IT and network operations','Continue learning cloud computing and modern digital technologies'];
$learning = ['Networking fundamentals and Cisco lab practice','PHP, MySQL and full-stack web development','Cloud computing concepts and practical exercises','Creative technology, Photoshop and AI-assisted workflows'];
$certifications = ['No certificates are listed as verified yet. Add a certificate only after confirming its issuer, title and completion date.'];
$year = date('Y');
$cvPath = __DIR__ . '/assets/eidle-abdiqani-hussein-cv.pdf';
$cvExists = is_file($cvPath);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#080b18">
<meta name="description" content="Portfolio of Eidle Abdiqani Hussein — IT student interested in networking, digital technology, programming and creative solutions.">
<meta property="og:title" content="Eidle Abdiqani Hussein | IT Portfolio">
<meta property="og:description" content="Exploring Technology. Building Skills. Creating Digital Solutions.">
<meta property="og:type" content="website">
<meta property="og:url" content="">
<title>Eidle Abdiqani Hussein | IT & Networking Portfolio</title>
<link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="ambient ambient-one"></div><div class="ambient ambient-two"></div>
<header class="site-header">
  <a class="brand" href="#home" aria-label="Eidle home"><span class="brand-mark">E<span>.</span></span><span class="brand-name">EIDLE<span> / PORTFOLIO</span></span></a>
  <button class="menu-toggle" aria-label="Open navigation" aria-expanded="false"><i></i><i></i><i></i></button>
  <nav class="nav" aria-label="Main navigation">
    <a href="#about">About</a><a href="#skills">Skills</a><a href="#projects">Projects</a><a href="#services">Services</a><a href="#journey">Journey</a><a class="nav-contact" href="#contact">Let's talk <span>↗</span></a>
  </nav>
</header>
<main>
<section class="hero section-wrap" id="home">
  <div class="hero-copy reveal">
    <div class="eyebrow"><span class="status-dot"></span> OPEN TO LEARNING & OPPORTUNITIES <span class="eyebrow-line"></span></div>
    <p class="hero-kicker">HELLO, I'M</p>
    <h1>Eidle Abdiqani<br><span>Hussein.</span></h1>
    <p class="hero-role"><?= htmlspecialchars($site['headline']) ?></p>
    <p class="hero-tagline"><?= htmlspecialchars($site['tagline']) ?></p>
    <div class="hero-actions"><a class="btn btn-primary" href="#projects">Explore My Work <span>↗</span></a><a class="btn btn-ghost" href="#contact">Contact Me <span>→</span></a></div>
    <div class="hero-meta"><span>⌖ <?= htmlspecialchars($site['location']) ?></span><span class="meta-divider"></span><span>Curious mind. Practical learner.</span></div>
  </div>
  <div class="hero-visual reveal">
    <div class="visual-orbit orbit-a"></div><div class="visual-orbit orbit-b"></div>
    <div class="portrait-frame">
      <div class="portrait-grid"></div>
      <img class="profile-photo" src="assets/iidle.png" alt="Portrait of Eidle Abdiqani Hussein">
      <div class="frame-corner corner-tl"></div><div class="frame-corner corner-br"></div>
    </div>
    <div class="floating-chip chip-top"><span class="chip-pulse"></span> NETWORKING</div>
    <div class="floating-chip chip-bottom"><span>⌘</span> DIGITAL CREATIVE</div>
    <div class="visual-index">01 <span>—</span> 04</div>
  </div>
  <a class="scroll-cue" href="#about"><span></span> SCROLL TO EXPLORE</a>
</section>
<section class="section section-wrap" id="about">
 <div class="section-heading reveal"><p class="eyebrow">01 / ABOUT ME</p><h2>Curiosity into <span>capability.</span></h2></div>
 <div class="about-grid">
  <div class="about-lead reveal"><p class="large-copy">I’m an Information Technology student with a growing interest in how technology connects people, systems and ideas.</p></div>
  <div class="about-body reveal"><p>I enjoy exploring computer networking, digital creativity, programming and emerging technologies. Through university study and practical exercises, I’m building a foundation in network configuration, web development, database concepts and creative tools.</p><p>I value continuous learning, careful problem-solving and documenting what I build. My focus is on turning knowledge into practical skills, improving through hands-on projects and preparing for opportunities where I can contribute while continuing to grow.</p><div class="about-note"><span class="note-symbol">✳</span><span>My approach: learn consistently, practise deliberately, improve continuously.</span></div></div>
 </div>
</section>
<section class="section section-wrap" id="skills">
 <div class="section-heading reveal"><p class="eyebrow">02 / TECHNICAL TOOLKIT</p><h2>Skills in <span>progress.</span></h2><p class="section-sub">A transparent snapshot of my current knowledge and practical learning areas.</p></div>
 <div class="skills-grid">
 <?php foreach($skills as $i=>$s): ?><article class="skill-card reveal"><div class="skill-top"><span class="skill-number"><?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></span><span class="skill-level"><?= htmlspecialchars($s[1]) ?></span></div><h3><?= htmlspecialchars($s[0]) ?></h3><p><?= htmlspecialchars($s[2]) ?></p><div class="skill-line"><span></span></div></article><?php endforeach; ?>
 </div>
</section>
<section class="section section-wrap" id="projects">
 <div class="section-heading reveal"><p class="eyebrow">03 / SELECTED WORK</p><h2>Learning by <span>building.</span></h2><p class="section-sub">A growing collection of practice, experiments and projects. Details can be expanded as work is documented.</p></div>
 <div class="projects-grid">
 <?php foreach($projects as $i=>$p): ?><article class="project-card reveal"><div class="project-art art-<?= $i+1 ?>"><span class="art-code"><?= ['01 / NETWORK','02 / WEB STACK','03 / AI STUDIO','04 / VISUAL DESIGN','05 / OPEN SOURCE','06 / CLOUD LAB'][$i] ?></span><div class="art-orb"></div><span class="art-symbol"><?= ['⌘','{ }','✳','◈','⑂','☁'][$i] ?></span></div><div class="project-info"><div class="project-category"><?= htmlspecialchars($p[2]) ?></div><h3><?= htmlspecialchars($p[0]) ?></h3><p><?= htmlspecialchars($p[1]) ?></p><a class="text-link" href="<?= $p[3] ? htmlspecialchars($p[3]) : '#contact' ?>" <?= $p[3] ? 'target="_blank" rel="noopener noreferrer"' : '' ?>><?= $p[3] ? 'View GitHub profile' : 'Details coming as work is documented' ?> <span>↗</span></a></div></article><?php endforeach; ?>
 </div>
 <div class="github-banner reveal"><div><span class="eyebrow">CODE & EXPERIMENTS</span><h3>Follow the learning in public.</h3><p>Visit my GitHub profile for repositories and updates.</p></div><a class="btn btn-primary" href="<?= htmlspecialchars($site['github']) ?>" target="_blank" rel="noopener noreferrer">Explore GitHub ↗</a></div>
</section>
<section class="section section-wrap" id="services">
 <div class="section-heading reveal"><p class="eyebrow">04 / HOW I CAN HELP</p><h2>Practical skills. <span>Useful support.</span></h2><p class="section-sub">Potential entry-level services aligned with my current abilities and learning experience.</p></div>
 <div class="services-grid"><?php foreach($services as $i=>$s): ?><article class="service-card reveal"><div class="service-icon"><?= ['⌘','▦','◈','✳','{ }','▣','ϟ'][$i] ?></div><div><span class="service-index">0<?= $i+1 ?></span><h3><?= htmlspecialchars($s[0]) ?></h3><p><?= htmlspecialchars($s[1]) ?></p></div><span class="service-arrow">↗</span></article><?php endforeach; ?></div>
 <p class="fine-print">Services are offered within my current competence. Scope, availability and requirements should be discussed before any engagement.</p>
</section>
<section class="section section-wrap journey-section" id="journey">
 <div class="section-heading reveal"><p class="eyebrow">05 / GROWTH & DIRECTION</p><h2>The journey is <span>ongoing.</span></h2></div>
 <div class="journey-grid">
  <article class="journey-panel reveal"><div class="panel-label">EDUCATION</div><div class="panel-icon">⌂</div><h3>Information Technology</h3><p><?= htmlspecialchars($education) ?></p><span class="panel-foot">UNIVERSITY STUDIES · IN PROGRESS</span></article>
  <article class="journey-panel reveal"><div class="panel-label">CERTIFICATIONS</div><div class="panel-icon">◇</div><h3>Verified credentials</h3><?php foreach($certifications as $c): ?><p><?= htmlspecialchars($c) ?></p><?php endforeach; ?><span class="panel-foot">EDIT THIS SECTION WHEN VERIFIED</span></article>
  <article class="journey-panel reveal"><div class="panel-label">LEARNING JOURNEY</div><div class="panel-icon">↗</div><h3>What I’m developing</h3><ul><?php foreach($learning as $l): ?><li><?= htmlspecialchars($l) ?></li><?php endforeach; ?></ul></article>
  <article class="journey-panel reveal"><div class="panel-label">PROFESSIONAL GOALS</div><div class="panel-icon">◎</div><h3>Where I’m heading</h3><ul><?php foreach($goals as $g): ?><li><?= htmlspecialchars($g) ?></li><?php endforeach; ?></ul></article>
 </div>
 <div class="cv-strip reveal"><div><span class="eyebrow">PROFILE DOCUMENT</span><h3>Want to know more?</h3><p>Download my CV for a concise overview of my education and skills.</p></div><?php if($cvExists): ?><a class="btn btn-primary" href="assets/eidle-abdiqani-hussein-cv.pdf" download>Download CV ↓</a><?php else: ?><span class="btn btn-disabled" aria-disabled="true">CV coming soon</span><?php endif; ?></div>
</section>
<section class="contact-section" id="contact">
 <div class="section-wrap contact-wrap">
  <div class="contact-copy reveal"><p class="eyebrow">06 / GET IN TOUCH</p><h2>Have an idea?<br><span>Let’s connect.</span></h2><p>I’m open to meaningful conversations, learning opportunities and collaborations that align with my current skills and professional growth.</p>
   <a class="contact-detail" href="mailto:<?= htmlspecialchars($site['email']) ?>"><span class="detail-icon">@</span><span><small>EMAIL</small><?= htmlspecialchars($site['email']) ?></span><b>↗</b></a>
   <a class="contact-detail" href="https://wa.me/252905641628" target="_blank" rel="noopener noreferrer"><span class="detail-icon">◉</span><span><small>WHATSAPP</small><?= htmlspecialchars($site['phone']) ?></span><b>↗</b></a>
   <div class="social-row"><a href="<?= htmlspecialchars($site['github']) ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a><a href="<?= htmlspecialchars($site['linkedin']) ?>" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a></div>
  </div>
  <div class="contact-form-wrap reveal"><div class="form-heading"><span class="form-step">SEND A MESSAGE</span><span class="form-dot"></span></div>
   <form id="contactForm" action="contact.php" method="post" novalidate>
    <label for="name">Your name</label><input id="name" name="name" type="text" placeholder="Name" minlength="2" maxlength="80" required>
    <label for="email">Email address</label><input id="email" name="email" type="email" placeholder="you@example.com" maxlength="150" required>
    <label for="subject">Subject</label><input id="subject" name="subject" type="text" placeholder="What would you like to discuss?" maxlength="120" required>
    <label for="message">Message</label><textarea id="message" name="message" rows="4" placeholder="Write your message..." minlength="10" maxlength="3000" required></textarea>
    <div class="form-honeypot" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
    <button class="btn btn-primary form-submit" type="submit">Send message <span>↗</span></button>
    <p class="form-feedback" id="formFeedback" role="status" aria-live="polite">Messages are sent only when the server email configuration is enabled.</p>
   </form>
  </div>
 </div>
</section>
</main>
<footer class="footer"><div class="section-wrap footer-inner"><a class="brand" href="#home"><span class="brand-mark">E<span>.</span></span><span class="brand-name">EIDLE<span> / PORTFOLIO</span></span></a><p>Designed with curiosity. Built for what’s next.</p><div class="footer-links"><a href="<?= htmlspecialchars($site['github']) ?>" target="_blank" rel="noopener noreferrer">GitHub</a><a href="<?= htmlspecialchars($site['linkedin']) ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a><a href="mailto:<?= htmlspecialchars($site['email']) ?>">Email</a></div><small>© <?= $year ?> Eidle Abdiqani Hussein. All rights reserved.</small></div></footer>
<script src="assets/script.js"></script>
</body></html>