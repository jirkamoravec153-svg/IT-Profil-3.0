<?php
// Start session for flash messages
session_start();

// Load profile data from JSON
$profileJson = file_get_contents('profile.json');
$profile = json_decode($profileJson, true);

// Handle errors
if ($profile === null) {
    die('Chyba: Nelze načíst profile.json');
}

// Get profile data
$name = htmlspecialchars($profile['name'] ?? 'Neznámý');
$tagline = htmlspecialchars($profile['tagline'] ?? '');

// Get flash messages
$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';

// Clear flash messages
unset($_SESSION['errors']);
unset($_SESSION['success']);
unset($_SESSION['form_data']);
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $name; ?> - IT Profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">JM</div>
            <ul class="nav-links">
                <li><a href="#about">O mně</a></li>
                <li><a href="#skills">Dovednosti</a></li>
                <li><a href="#interests">Zájmy</a></li>
                <li><a href="#goals">Cíle</a></li>
                <li><a href="#contact">Kontakt</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <div class="hero-text">
                <h1><?php echo $name; ?></h1>
                <p class="tagline"><?php echo $tagline; ?></p>
                <div class="cta-buttons">
                    <a href="#contact" class="btn btn-primary">Kontakt</a>
                    <a href="#about" class="btn btn-secondary">Více o mně</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="avatar">JM</div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section about">
        <div class="container">
            <h2 class="section-title">O mně</h2>
            <div class="about-content">
                <?php if (isset($profile['aboutMe']) && is_array($profile['aboutMe'])): ?>
                    <?php foreach ($profile['aboutMe'] as $item): ?>
                    <div class="about-card">
                        <div class="card-icon"><?php echo htmlspecialchars($item['icon'] ?? ''); ?></div>
                        <h3><?php echo htmlspecialchars($item['title'] ?? ''); ?></h3>
                        <p><?php echo htmlspecialchars($item['content'] ?? ''); ?></p>
                        <?php if (isset($item['highlight'])): ?>
                        <p class="highlight"><?php echo htmlspecialchars($item['highlight']); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="section skills">
        <div class="container">
            <h2 class="section-title">Dovednosti</h2>
            <div class="skills-grid">
                <?php if (isset($profile['skills']) && is_array($profile['skills'])): ?>
                    <?php foreach ($profile['skills'] as $skill): ?>
                    <div class="skill-item">
                        <div class="skill-icon"><?php echo htmlspecialchars($skill['icon'] ?? ''); ?></div>
                        <h3><?php echo htmlspecialchars($skill['name'] ?? ''); ?></h3>
                        <p><?php echo htmlspecialchars($skill['description'] ?? ''); ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Interests Section -->
    <section id="interests" class="section interests">
        <div class="container">
            <h2 class="section-title">Co mě Baví</h2>
            <div class="interests-list">
                <?php if (isset($profile['interests']) && is_array($profile['interests'])): ?>
                    <?php foreach ($profile['interests'] as $interest): ?>
                    <div class="interest-item">
                        <span class="interest-number"><?php echo htmlspecialchars($interest['number'] ?? ''); ?></span>
                        <h3><?php echo htmlspecialchars($interest['title'] ?? ''); ?></h3>
                        <p><?php echo htmlspecialchars($interest['description'] ?? ''); ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Goals Section -->
    <section id="goals" class="section goals">
        <div class="container">
            <h2 class="section-title">Moje Cíle</h2>
            <div class="goals-content">
                <?php if (isset($profile['goals']) && is_array($profile['goals'])): ?>
                    <?php foreach ($profile['goals'] as $goal): ?>
                    <div class="goal-card">
                        <div class="goal-icon"><?php echo htmlspecialchars($goal['icon'] ?? ''); ?></div>
                        <h3><?php echo htmlspecialchars($goal['title'] ?? ''); ?></h3>
                        <p><?php echo htmlspecialchars($goal['content'] ?? ''); ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section contact">
        <div class="container">
            <h2 class="section-title">Kontakt</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Kontaktuj mě</h3>
                    <p>Máš nápad na projekt, nabídku práce nebo jen chceš chatovat o IT? Rád se ozveme!</p>
                    
                    <div class="contact-details">
                        <?php if (isset($profile['contact'])): ?>
                            <?php if (isset($profile['contact']['email'])): ?>
                            <div class="detail-item">
                                <span class="detail-icon">📧</span>
                                <h4>Email</h4>
                                <p><a href="mailto:<?php echo htmlspecialchars($profile['contact']['email']); ?>">
                                    <?php echo htmlspecialchars($profile['contact']['email']); ?>
                                </a></p>
                            </div>
                            <?php endif; ?>

                            <?php if (isset($profile['contact']['phone'])): ?>
                            <div class="detail-item">
                                <span class="detail-icon">📱</span>
                                <h4>Telefon</h4>
                                <p><a href="tel:<?php echo htmlspecialchars(str_replace(' ', '', $profile['contact']['phone'])); ?>">
                                    <?php echo htmlspecialchars($profile['contact']['phone']); ?>
                                </a></p>
                            </div>
                            <?php endif; ?>

                            <?php if (isset($profile['contact']['location'])): ?>
                            <div class="detail-item">
                                <span class="detail-icon">📍</span>
                                <h4>Lokace</h4>
                                <p><?php echo htmlspecialchars($profile['contact']['location']); ?></p>
                            </div>
                            <?php endif; ?>

                            <?php if (isset($profile['contact']['linkedin'])): ?>
                            <div class="detail-item">
                                <span class="detail-icon">💼</span>
                                <h4>LinkedIn</h4>
                                <p><a href="<?php echo htmlspecialchars($profile['contact']['linkedin']); ?>" target="_blank">
                                    Navštívit profil
                                </a></p>
                            </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="contact-form">
                    <h3>Pošli mi zprávu</h3>
                    
                    <?php if (!empty($errors)): ?>
                    <div class="form-message error">
                        <strong>Chyba:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                    <div class="form-message success">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                    <?php endif; ?>
                    
                    <form id="contactForm" method="POST" action="process-contact.php">
                        <div class="form-group">
                            <label for="name">Jméno *</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="subject">Předmět *</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Zpráva *</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Odeslat zprávu</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 <?php echo htmlspecialchars($profile['name'] ?? 'Jiří Moravec'); ?>. Všechna práva vyhrazena.</p>
            <p style="font-size: 0.9rem; margin-top: 0.5rem;">Vytvořeno s ❤️ pro IT</p>
        </div>
    </footer>
</body>
</html>
