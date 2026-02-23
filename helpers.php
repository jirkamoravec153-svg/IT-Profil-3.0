<?php
/**
 * Helper functions for IT Profile
 * Pomocné funkce pro IT profil
 */

/**
 * Safe output of data
 * Bezpečný výstup dat
 * 
 * @param mixed $data Data to output
 * @param string $default Default value if data is empty
 * @return string Escaped HTML-safe string
 */
function safe_output($data, $default = '') {
    if (empty($data)) {
        return htmlspecialchars($default, ENT_QUOTES, 'UTF-8');
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Load profile data from JSON
 * Načtení dat profilu z JSON
 * 
 * @param string $filePath Path to JSON file
 * @return array Profile data array
 * @throws Exception If file not found or JSON invalid
 */
function load_profile_data($filePath) {
    if (!file_exists($filePath)) {
        throw new Exception("Soubor $filePath nebyl nalezen.");
    }

    $json = file_get_contents($filePath);
    $data = json_decode($json, true);

    if ($data === null) {
        throw new Exception('Chyba při parsování JSON souboru.');
    }

    return $data;
}

/**
 * Render profile section
 * Vyrenderuj sekci profilu
 * 
 * @param array $items Items to render
 * @param string $template Template name (skills, interests, goals, etc.)
 */
function render_items($items, $template) {
    if (!is_array($items) || empty($items)) {
        return;
    }

    foreach ($items as $item) {
        switch ($template) {
            case 'skills':
                render_skill_item($item);
                break;
            case 'interests':
                render_interest_item($item);
                break;
            case 'goals':
                render_goal_item($item);
                break;
            case 'about':
                render_about_item($item);
                break;
        }
    }
}

/**
 * Render skill item
 * @param array $skill Skill data
 */
function render_skill_item($skill) {
    echo '<div class="skill-item">';
    echo '<div class="skill-icon">' . safe_output($skill['icon'] ?? '') . '</div>';
    echo '<h3>' . safe_output($skill['name'] ?? '') . '</h3>';
    echo '<p>' . safe_output($skill['description'] ?? '') . '</p>';
    echo '</div>';
}

/**
 * Render interest item
 * @param array $interest Interest data
 */
function render_interest_item($interest) {
    echo '<div class="interest-item">';
    echo '<span class="interest-number">' . safe_output($interest['number'] ?? '') . '</span>';
    echo '<h3>' . safe_output($interest['title'] ?? '') . '</h3>';
    echo '<p>' . safe_output($interest['description'] ?? '') . '</p>';
    echo '</div>';
}

/**
 * Render goal item
 * @param array $goal Goal data
 */
function render_goal_item($goal) {
    echo '<div class="goal-card">';
    echo '<div class="goal-icon">' . safe_output($goal['icon'] ?? '') . '</div>';
    echo '<h3>' . safe_output($goal['title'] ?? '') . '</h3>';
    echo '<p>' . safe_output($goal['content'] ?? '') . '</p>';
    echo '</div>';
}

/**
 * Render about item
 * @param array $item About data
 */
function render_about_item($item) {
    echo '<div class="about-card">';
    echo '<div class="card-icon">' . safe_output($item['icon'] ?? '') . '</div>';
    echo '<h3>' . safe_output($item['title'] ?? '') . '</h3>';
    echo '<p>' . safe_output($item['content'] ?? '') . '</p>';
    if (isset($item['highlight'])) {
        echo '<p class="highlight">' . safe_output($item['highlight']) . '</p>';
    }
    echo '</div>';
}

/**
 * Validate email
 * @param string $email Email to validate
 * @return bool
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate string length
 * @param string $string String to validate
 * @param int $min Minimum length
 * @param int $max Maximum length
 * @return bool
 */
function validate_length($string, $min = 1, $max = 255) {
    $length = strlen($string);
    return $length >= $min && $length <= $max;
}
?>
