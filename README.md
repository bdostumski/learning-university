# 🎓 Learning University

> A collection of full-stack web development projects showcasing modern technologies and best practices in software engineering.

A portfolio of university coursework demonstrating proficiency in front-end and back-end development, database design, API architecture, containerization, and cloud deployment.

---

## 📚 Projects

### 🎨 [DAVINCI — Online Drawing Application](./javascript-drawing/)

A fully-featured browser-based paint application that rivals desktop drawing tools.

**Features:**
- ✏️ Drawing tools (pencil, brush, eraser, shapes)
- 🎨 Color picker and customizable brush sizes
- 📐 Geometric shape tools (rectangle, circle, line)
- 💾 Save/download artwork
- 🌐 Progressive responsive design

**Tech Stack:**
- HTML5 Canvas API
- Vanilla JavaScript ES6+ (classes, modules, arrow functions)
- SASS/CSS3 for responsive styling
- Docker & Vagrant for deployment
- Kubernetes (Minikube) orchestration

**Links:**
- 🔗 [Live Demo](https://bdostumski.github.io/learning-javascript/)
- 🎬 [Video Demo](https://youtu.be/jfASHPJ5DmU)
- 📂 [Repository](./javascript-drawing/)

---

### 📰 [simpleBLOG — Multi-User Blog Platform](./php-blog-page/)

A full-featured blog management system with separate public-facing and admin interfaces.

**Features:**
- 📝 Create, edit, and delete articles (admin panel)
- 🔐 Secure authentication & session management
- 🏠 Dynamic homepage with article previews
- 📧 Contact form with email notifications
- 📅 Calendar widget in sidebar
- 🖼️ Image upload support

**Tech Stack:**
- PHP with OOP architecture
- SQL (MySQL) database
- HTML5 & Bootstrap for responsive UI
- JavaScript/jQuery for interactivity
- PHPMailer for email functionality
- Docker Compose for containerized deployment
- Apache Web Server

**Default Credentials:**
- Username: `root`
- Password: `root`

**Links:**
- 🎬 [Video Demo](https://www.youtube.com/watch?v=YKbuZ7UPjUs&t=14s)
- 📂 [Repository](./php-blog-page/)
- 📖 [Detailed README](./php-blog-page/README.md)

---

### 💳 [E-Commerce REST API](./nodejs-e-commerce-api/)

A production-ready REST API for e-commerce platforms with comprehensive security features and authentication.

**Features:**
- 🛍️ Product & category management
- 👤 User authentication & authorization (JWT)
- 🛒 Shopping cart & order processing
- 💰 Payment integration ready
- 🔐 Secure password hashing (bcrypt)
- 🚨 Rate limiting & input validation
- 📊 Logging & monitoring (Morgan)

**Tech Stack:**
- Node.js with Express.js framework
- MongoDB for database
- JWT for authentication
- Mongoose for ODM
- Security: Helmet, XSS protection, CORS
- Joi for schema validation
- bcryptjs for password security
- Nodemon for development

**Prerequisites:**
- Node.js 18.x or higher

**Links:**
- 📂 [Repository](./nodejs-e-commerce-api/)
- 📖 [API Documentation](./nodejs-e-commerce-api/consumers/README.md)
- 🧪 [Postman Collection](./nodejs-e-commerce-api/consumers/)

---

### 🌐 [Personal Portfolio & Blog](https://github.com/bdostumski/bdostumski.github.io)

A minimalist personal website and technical blog built entirely with GNU Emacs and Org Mode, published to GitHub Pages with zero JavaScript frameworks.

**Features:**
- 📝 Technical blog with tag-based organization
- 🎓 Digital certificates showcase
- 👤 Personal biography & CV
- 🎨 Dark theme inspired by Doom Emacs
- 📱 Fully responsive design
- ⚡ Fast static site (no frameworks or dependencies)
- 🤖 Automated Org Babel blog index generation
- 🔄 GitHub Actions CI/CD deployment

**Tech Stack:**
- **Content:** Org Mode (`.org` files)
- **Build:** Emacs 29.1+ with `ox-publish` & `htmlize`
- **Styling:** Hand-written CSS (Doom One dark theme)
- **JavaScript:** Vanilla JS (modeline, mobile nav, code copy)
- **Hosting:** GitHub Pages
- **CI/CD:** GitHub Actions

**Live:** 🔗 **[bdostumski.github.io](https://bdostumski.github.io/)**

**Key Learning:**
- Demonstrates that production-ready websites don't require Node.js or build frameworks
- Pure Emacs Lisp automation for content generation
- Zero-config static site publishing with GitHub Pages

---

### 🐧 [arch-frame — Automated Arch Linux Setup Framework](./linux-shell-scripting/)

A professional-grade shell scripting framework that automates complete Arch Linux system installation and configuration with 100+ GB of software in a single command.

**Features:**
- 🤖 One-command automated installation & configuration
- 🐚 Dual shell support (Zsh & Bash) with shared configuration
- 📦 100+ pre-configured packages organized by category
- 🎨 Beautiful terminal with Powerlevel10k + Nerd Fonts + plugins
- 🛡️ Security-first: ClamAV antivirus, UFW firewall, GPG encryption
- 🖥️ Machine profiles (laptop, desktop, server, workstation)
- 📧 Email integration (mu4e + isync + msmtp)
- 🧠 Pre-configured Doom Emacs IDE with LSP, org-mode, Magit
- 🔀 Rich Git configuration with 100+ aliases & delta diffs
- 🔧 Polyglot dev environment (Python, Node, Go, Rust, Java, Ruby, etc.)
- 🧩 Built-in templates (Git, Docker, Kubernetes, Vagrant)
- ⚡ Idempotent & safe (backups all existing configs)

**Tech Stack:**
- Bash/Zsh shell scripting
- Arch Linux pacman + AUR (yay)
- Doom Emacs configuration
- Git automation
- Docker & Kubernetes ready
- Virtualisation (QEMU/KVM, VirtualBox)

**Use Cases:**
- 🖥️ Provision developer workstations consistently
- 🔒 Enforce security policies at installation time
- ⚙️ Deploy specialized Linux environments
- 📋 Standardize tooling across engineering teams
- 🔄 Quick system rebuild after hardware failure

**Links:**
- 📂 [Repository](./linux-shell-scripting/)
- 📖 [Complete Documentation](./linux-shell-scripting/README.md)
- 🔗 [Udemy Certificate](https://bdostumski.github.io/certificates/udemy-linux-shell-scripting.html)

## 🛠️ Technologies Used Across Projects

<table>
<tr>
<td align="center">
  <strong>Frontend</strong><br/>
  HTML5 • CSS3 • SASS<br/>
  JavaScript ES6+ • jQuery<br/>
  Bootstrap • Canvas API
</td>
<td align="center">
  <strong>Backend</strong><br/>
  Node.js • Express<br/>
  PHP • Apache<br/>
  SQL • MongoDB
</td>
<td align="center">
  <strong>DevOps</strong><br/>
  Docker • Docker Compose<br/>
  Vagrant • Kubernetes<br/>
  Minikube
</td>
<td align="center">
  <strong>System Admin</strong><br/>
  Bash/Zsh Shell<br/>
  Arch Linux • Linux tools<br/>
  Package management
</td>
</tr>
</table>

---

## 👨‍💻 Author

**Borislav Dostumski** — Created while pursuing studies at the University of Information Technologies.
