# Ahanaf Theme Pro 🚀

A modern, highly customizable WordPress theme built with PHP, CSS Glassmorphism design system, WP Live Customizer API, front-end Login & Registration, and Protected Blog Reading features.

## ✨ Key Features

- 🎨 **WP Live Customizer (`Appearance -> Customize`)**: Change accent colors, hero banner title & copy, guest login gate notices, and footer text/social links live from the admin dashboard.
- 🔐 **Front-End Authentication**:
  - Custom Login page template (`template-login.php`) & shortcode `[ahanaf_login_form]`.
  - Custom Registration page template (`template-register.php`) & shortcode `[ahanaf_register_form]`.
  - Automatic post-registration authentication and secure password encryption using native WordPress core functions (`wp_create_user`, `wp_signon`).
- 🛡️ **Protected Blog Content**:
  - Unauthenticated guest visitors see post excerpts along with a glassmorphism login/register prompt CTA card.
  - Logged-in users enjoy full access to read all articles.
- 💎 **Modern Glassmorphism UI**: Built with Google Fonts (*Outfit* & *Inter*), FontAwesome 6 icons, responsive grid layout, and CSS custom properties.
- 🧱 **Gutenberg & Block Editor Support**: Alignment support (`align-wide`), responsive embeds, and widget areas.

## 📁 Theme Structure

```text
ahanaf-theme-pro/
├── assets/
│   └── js/
│       └── main.js
├── inc/
│   └── customizer.php
├── template-parts/
│   └── content-post.php
├── style.css
├── functions.php
├── header.php
├── footer.php
├── index.php
├── single.php
├── page.php
├── template-login.php
└── template-register.php
```

## 🛠️ Installation & Setup

1. Copy or clone this repository into your WordPress installation under `wp-content/themes/ahanaf-theme-pro`.
2. Go to **WP Admin -> Appearance -> Themes** and activate **Ahanaf Theme Pro**.
3. Enable user registration in **WP Admin -> Settings -> General -> Membership** (Check *Anyone can register*).
4. Create pages for **Login** (Template: `Custom Login`) and **Register** (Template: `Custom Register`).
5. Customize colors and hero section from **Appearance -> Customize**.

---
*Developed with ❤️ using WordPress & PHP.*
