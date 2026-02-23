# IT-Profil-3.0

Moderní webová stránka osobního IT profilu vytvořená v PHP. Data jsou uložena v JSON souboru a dynamicky generované pomocí PHP bez použití JavaScriptu pro renderování obsahu.

## 📋 Features

- ✅ **PHP-generated HTML** - Dynamické generování HTML z PHP
- ✅ **JSON data storage** - Data uložena v profile.json
- ✅ **Security** - htmlspecialchars() pro bezpečný výstup
- ✅ **Responsive design** - Funguje na všech zařízeních
- ✅ **Contact form** - Kontaktní formulář s validací
- ✅ **No JavaScript rendering** - Obsah se generuje na serveru

## 📁 Struktura projektu

```
IT-Profil-3.0/
├── index.php              # Hlavní stránka (PHP)
├── process-contact.php    # Zpracování kontaktního formuláře
├── helpers.php            # Pomocné funkce
├── profile.json           # Data profilu
├── style.css              # Stylování
├── script.js              # Minimální JavaScript (scroll, animace)
├── .htaccess              # Bezpečnostní konfigurace
└── README.md              # Tato dokumentace
```

## 🚀 Spuštění projektu

### Předpoklady
- PHP 7.4+ 
- Lokální webserver (doporučeno: Docker, XAMPP nebo vestavěný PHP server)

### Možnosti spuštění

#### 1. Vestavěný PHP server
```bash
php -S localhost:8000
```
Pak navštiv: `http://localhost:8000`

#### 2. Docker
```bash
docker run -it --rm -v $(pwd):/app -w /app -p 8000:8000 php:latest php -S 0.0.0.0:8000
```

#### 3. XAMPP / Apache
Umístí složku do `htdocs` a navštív `http://localhost/IT-Profil-3.0`

## 📝 Konfigurační soubory

### profile.json
Obsahuje všechny údaje profilu:
- `name` - Jméno
- `tagline` - Krátký přehled
- `skills` - Pole dovedností
- `interests` - Pole zájmů
- `goals` - Pole cílů
- `contact` - Kontaktní údaje

```json
{
  "name": "Jiří Moravec",
  "skills": [
    {
      "name": "Robotika",
      "description": "..."
    }
  ]
}
```

### PHP Funkce

#### safe_output($data, $default = '')
Bezpečný výstup dat s htmlspecialchars()

```php
echo safe_output($profile['name']);
```

#### load_profile_data($filePath)
Načtení JSON dat

```php
$profile = load_profile_data('profile.json');
```

#### render_items($items, $template)
Generování sekcí

```php
render_items($profile['skills'], 'skills');
```

## 🔒 Bezpečnost

- ✅ Všechny výstupy jsou escapeovány pomocí `htmlspecialchars()`
- ✅ Formulář je validován na serveru
- ✅ Email je validován pomocí `filter_var()`
- ✅ .htaccess chrání citlivé soubory
- ✅ Bezpečnostní HTTP headers

## 📚 Git Historie

Projekt sleduje Conventional Commits:

```
feat(php): main features
fix(php): bug fixes
style(css): styling changes
docs(readme): documentation
chore(config): configuration
```

Viz: `git log --oneline`

## 💡 Jak přidat nové dovednosti

1. Edituj `profile.json`
2. Přidej nový objekt do `skills` arraye

```json
{
  "icon": "🎯",
  "name": "Nová dovednost",
  "description": "Popis dovednosti"
}
```

3. Při příštím načtení se nová dovednost automaticky zobrazí

## 🐛 Řešení problémů

### Chyba: "Nelze načíst profile.json"
- Ověř, že soubor existuje v kořenovém adresáři
- Zkontroluj oprávnění k čtení souboru

### Formulář se neodešle
- Ověř, že PHP má oprávnění k psaní
- Zkontroluj konfiguraci webserveru

## 📄 Licence

Projekt Jiřího Moravce - 2026

---

**Autor:** Jiří Moravec  
**Email:** jiri.moravec@example.com  
**Třída:** Střední průmyslová škola na Příbrami
