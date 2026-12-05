# Printer Assistance (PHP Version)

A full-featured printer driver and setup assistance web application converted from Next.js to native, lightweight PHP. Designed for seamless deployment on **Vercel** via Serverless PHP runtime (`vercel-php`) or any traditional PHP hosting server (Apache/Nginx/Local CLI).

---

## 🚀 Features

- **Model-Matched Flow & Brand Pages**:
  - HP (`/hp`, `/printer/hp`)
  - Canon (`/printer/canon`)
  - Epson (`/printer/epson`)
  - Brother (`/printer/brother`)
- **Interactive Multi-Step Diagnostic Wizard**:
  - USB / Wi-Fi connection check
  - Multi-stage diagnostic loader animation
  - 28-second real-time streaming terminal log simulation (`driver-installation.exe`) with error code reporting and warranty alerts
- **Interactive Driver Download Simulator** (`/hp/download/{id}`):
  - Real-time animated circular progress gauge & multi-step downloader
  - Download success confirmation & installation trigger
  - Critical error code simulation (0x800F020B) with direct live chat escalation
- **Real-Time Autocomplete Search**:
  - Live model filtering across 247+ popular printer models with keyboard navigation (Up/Down/Enter/Escape)
  - Dedicated JSON API (`/api/search?q=...`)
- **Category Support Hubs**:
  - Software & Drivers (`/hp/software-drivers`) with accordion FAQs
  - Printer Support (`/hp/printer-support`)
  - Computer Support (`/hp/computer-support`)
  - Laptop Setup (`/hp/laptop-setup`)
  - Desktop Setup (`/hp/desktop-setup`)
  - Audio & Peripherals Setup (`/hp/audio-setup`)
- **Contact & Legal Suite**:
  - Support ticket submission form (`/contact`) with live chat
  - Privacy Policy (`/PrivacyPolicy`)
  - Terms of Use (`/TermsofUse`)
  - Refund Policy (`/RefundPolicy`)
  - Disclaimer (`/Disclaimer`)
- **Third-Party Integrations**:
  - JivoChat live widget integrated across all pages and error escalation panels
  - Lucide icons & Tailwind CSS styling

---

## 📁 Project Structure

```text
├── api/
│   ├── index.php             # Vercel entrypoint / Front Controller
│   └── search.php            # JSON search API endpoint
├── config/
│   └── printers.php          # 247+ printer model catalog array
├── includes/
│   ├── meta.php              # Global HTML <head>, Tailwind CDN, fonts, CSS, Lucide
│   ├── header.php            # Top brand header with live search & ask button
│   ├── footer.php            # HP & category pages dark footer
│   ├── legal-footer.php      # Main site disclaimer & legal navigation footer
│   └── router.php            # Clean URL dispatcher & route handler
├── views/
│   ├── home.php              # Homepage with brand selector & checklist
│   ├── contact.php           # Contact Support page
│   ├── disclaimer.php        # Disclaimer page
│   ├── privacy.php           # Privacy Policy page
│   ├── refund.php            # Refund Policy page
│   ├── terms.php             # Terms of Use page
│   ├── hp/
│   │   ├── index.php         # HP Support home
│   │   ├── software-drivers.php
│   │   ├── printer-setup.php
│   │   ├── printer-support.php
│   │   ├── computer-support.php
│   │   ├── laptop-setup.php
│   │   ├── desktop-setup.php
│   │   ├── audio-setup.php
│   │   └── download.php      # Dynamic download simulation
│   └── printer/
│       └── brand.php         # Dynamic multi-brand diagnostic wizard
├── public/
│   ├── css/style.css         # Custom animations & theme styles
│   ├── js/
│   │   ├── search.js         # Real-time search & autocomplete
│   │   ├── home.js           # Home accordion, modal, & brand selector
│   │   ├── download.js       # HP download & installation simulation
│   │   └── wizard.js         # Brand wizard & terminal diagnostic stream
│   └── (images: hp.png, canon.png, brother.png, epson.png, hero1.png, etc.)
├── index.php                 # Local development router (php -S)
├── vercel.json               # Vercel deployment & runtime configuration
├── .vercelignore             # Deployment ignore file
└── README.md
```

---

## 💻 Local Development

To run the application locally using PHP's built-in server:

```bash
php -S localhost:8000 index.php
```

Open your browser and navigate to:
[http://localhost:8000](http://localhost:8000)

All routes, clean URLs, and static assets will function immediately.

---

## ☁️ Deploying to Vercel

The project is pre-configured with `vercel.json` using the community-tested `vercel-php` serverless runtime:

### Option A: Using Vercel CLI

1. Install Vercel CLI (if not already installed):
   ```bash
   npm install -g vercel
   ```
2. Log in and deploy from project directory:
   ```bash
   vercel
   ```
3. For production deployment:
   ```bash
   vercel --prod
   ```

### Option B: Deploying via GitHub / Git Repository

1. Push this repository to GitHub, GitLab, or Bitbucket.
2. Go to the [Vercel Dashboard](https://vercel.com/dashboard) and click **"Add New..." -> "Project"**.
3. Import your repository.
4. Leave Build & Output settings default (Vercel automatically detects `vercel.json`).
5. Click **"Deploy"**.
