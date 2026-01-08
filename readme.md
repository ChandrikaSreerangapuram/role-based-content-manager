# Role-Based Content Manager – WordPress Plugin

A lightweight WordPress plugin that restricts post content based on user roles.

## ✨ Features
- Restrict posts by WordPress user roles
- Admin UI to select allowed roles per post
- Custom messages for unauthorized or logged-out users
- Built using WordPress hooks and PHP

## 🛠️ Tech Stack
- PHP
- WordPress APIs & Hooks
- MySQL (via WordPress DB layer)
- HTML, CSS
- Git & GitHub

## 📦 Installation
1. Clone or download this repository
2. Place the folder inside:
    wp-content/plugins/

3. Activate **Role-Based Content Manager** from WordPress Admin → Plugins
4. Edit any post and select allowed roles from the sidebar

## ⚙️ How It Works
- Uses WordPress `add_meta_boxes` to provide an admin UI for role selection.
- Stores allowed roles using post meta.
- Hooks into `the_content` filter to control content visibility.
- Validates user roles using WordPress capability APIs.

## 📸 Usage
- Select roles allowed to view a post
- Logged-out or unauthorized users see a custom message

## 📸 Screenshots

### Plugin Activated
![Plugin Activated](screenshots/plugin-activated.png)

### Admin Role Selection
![Admin Meta Box](screenshots/admin-meta-box.png)

### Authorized User View
![Authorized View](screenshots/authorized-user-view.png)

### Unauthorized / Logged-Out View
![Unauthorized View](screenshots/unauthorized-user-view.png)

## 👨‍💻 Author
Chandrika Sreerangapuram  
GitHub: https://github.com/ChandrikaSreerangapuram

