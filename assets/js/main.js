/**
 * C-Script LocalHost Panel — World-Class Landing Page Client Script
 * Crafted with human attention to detail, micro-interactions, and high responsiveness.
 */

document.addEventListener('DOMContentLoaded', () => {
  initMobileMenu();
  initFeatureTabs();
  initVideoPlayer();
  initCopyButtons();
  initFaqAccordion();
  initPlatformNotificationModal();
  initSmoothScroll();
});

/* --------------------------------------------------------------------------
   1. Toast Notification System
   -------------------------------------------------------------------------- */
function showToast(message, type = 'info') {
  let toast = document.getElementById('toast-notification');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'toast-notification';
    document.body.appendChild(toast);
  }

  let icon = '⚡';
  if (type === 'success') icon = '✓';
  if (type === 'warn') icon = '⏳';
  if (type === 'copy') icon = '📋';

  toast.innerHTML = `<span style="font-size:16px;">${icon}</span> <span>${message}</span>`;
  toast.classList.add('show');

  setTimeout(() => {
    toast.classList.remove('show');
  }, 3500);
}

/* --------------------------------------------------------------------------
   2. Mobile Menu Toggle
   -------------------------------------------------------------------------- */
function initMobileMenu() {
  const btn = document.getElementById('mobile-menu-btn');
  const menu = document.getElementById('mobile-menu');
  if (!btn || !menu) return;

  btn.addEventListener('click', () => {
    const isHidden = menu.classList.contains('hidden');
    if (isHidden) {
      menu.classList.remove('hidden');
      btn.innerHTML = `
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      `;
    } else {
      menu.classList.add('hidden');
      btn.innerHTML = `
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
      `;
    }
  });

  // Close mobile menu on link click
  const links = menu.querySelectorAll('a');
  links.forEach(link => {
    link.addEventListener('click', () => {
      menu.classList.add('hidden');
      btn.innerHTML = `
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
      `;
    });
  });
}

/* --------------------------------------------------------------------------
   3. Interactive Feature Tabs (HitPay Style Showcase)
   -------------------------------------------------------------------------- */
const FEATURE_DATA = {
  php: {
    title: 'Multi-Version PHP (8.1 – 8.5), Security Monitor & Smart Repair',
    subtitle: 'Switch PHP versions, install verified updates, and safely diagnose or repair PHP/NGINX configuration.',
    badge: 'Smart Repair • Updated in v1.2.19',
    details: [
      'Proactive PHP Security Monitoring: Checks windows.php.net every 6 hours and flags outdated, security-only, or EOL runtimes.',
      '1-Click Security Patches & SHA-256 Verification: Validates official PHP downloads with SHA-256 checksums before installation.',
      'Instant toggle between PHP 8.1, 8.2, 8.3, 8.4, and recommended PHP 8.5.11 with pre-enabled extensions (curl, mysqli, pdo_mysql, mbstring, openssl, gd, zip).',
      'Smart Repair creates configuration backups, tests PHP runtime/config separately, and validates NGINX before reload.',
      'Detects port 80/443 conflicts without terminating another process; risky install, repair, or process actions need approval.',
      'Herd & XAMPP Independence: Runtimes stored safely in %APPDATA% — never deleted when uninstalling third-party apps.'
    ],
    codePreview: `<?php
// C-Script LocalHost Panel v1.2.25 — PHP & NGINX Smart Repair
echo "PHP runtime: " . PHP_VERSION . "\\n";
echo "Loaded config: " . php_ini_loaded_file() . "\\n";
echo "Repair policy: backup → validate → approve risky actions";
?>`,
    terminalTitle: 'c-script-security • php -v',
    terminalOutput: `[Smart Repair] PHP runtime check: passed • PHP configuration: issue found
[Backup] php.ini snapshot created before repair
[PHP] extension_dir fixed • loader references validated
[NGINX] Configuration test passed • safe reload ready
[Ports] 80/443 conflict detected • existing process left untouched`
  },
  node: {
    title: 'Node.js Projects, Interactive Console & Templates',
    subtitle: 'Create and import projects reliably, interact with running Node processes, and save GitHub starters as reusable templates.',
    badge: 'Node workflow improvements • v1.2.25',
    details: [
      'Install and select verified Windows x64 Node.js runtimes; run npm, npx, Corepack, Yarn, pnpm, or Bun in scoped project environments.',
      'Create and manage Vite, Next.js, and Express projects with detected scripts, frameworks, ports, and dependency state.',
      'Project creation reports progress and preserves failed or interrupted creations as recoverable error cards.',
      'Import public GitHub repositories through a safe Git clone, with a GitHub archive fallback when Git is unavailable.',
      'Save an imported starter as a named custom template and reuse it for future scaffolds.',
      'Send newline-terminated input to running Node processes from the interactive console; unsafe or oversized input is rejected.',
      'Earlier versions added build-first preview, readiness checks, and the framework component/dependency manager.'
    ],
    codePreview: `// Node.js project workflow\nImport: public GitHub repository\nFallback: GitHub archive if Git is missing\nTemplate: save and reuse custom starters\nConsole: send input to a running process\nCreation: progress + recoverable error state`,
    terminalTitle: 'node-project • console & templates',
    terminalOutput: `[Scaffold] Project creation progress is visible\n[GitHub] Repository cloned • project scan complete\n[Template] Saved as “Company starter” for reuse\n[Console] Input sent to running Node process\n[Recovery] Failed creation is persisted as an error card`
  },
  laravel: {
    title: 'Laravel Project Workflows, Artisan & Vite/HMR',
    subtitle: 'Create projects, install dependencies, run Artisan tasks, and keep Vite development assets working through local domains.',
    badge: 'Expanded in v1.2.7',
    details: [
      'Create a Laravel project or install dependencies from Add Site; non-empty non-Laravel folders are left untouched, and project registration waits for successful verification.',
      'Run allow-listed migrations, database seeding, cache clearing, and queue workers with streamed output, runtime limits, and stop controls.',
      'Automatic Laravel Vite/HMR proxying routes development assets and the HMR WebSocket through the local .test domain.',
      'Laravel public/ document-root detection and server.php routing continue to work without manual configuration.'
    ],
    codePreview: `<?php
// C-Script v1.2.7 — Laravel development workflow
define('LARAVEL_START', microtime(true));

if (file_exists(__DIR__.'/../vendor/autoload.php')) {
    require __DIR__.'/../vendor/autoload.php';
    $app = require_once __DIR__.'/../bootstrap/app.php';
    if (method_exists($app, 'handleRequest')) {
        // Laravel 11 Native Handler
        $app->handleRequest(\\Illuminate\\Http\\Request::capture());
    }
}`,
    terminalTitle: 'c-script-laravel • artisan & vite/hmr',
    terminalOutput: `[Add Site] Laravel project created and Composer dependencies verified
[Artisan] migrate -- Streamed output received (exit code 0)
[Vite] HMR detected on port 5173 -> proxied through https://ecommerce-api.test`
  },
  autoindex: {
    title: 'Smart Developer Directory Indexing (Autoindex)',
    subtitle: 'No index.php? Instant modern file browser with click-to-run execution and real-time search.',
    badge: 'v1.2+ Core Engine',
    details: [
      'Automatic fallback: Renders a sleek directory explorer when index.php or index.html is missing in any project folder.',
      'Physical AppData Router: Provisions autoindexRouter.php directly to %APPDATA% so native PHP binaries never hit Electron asar errors.',
      '1-Click Script Execution: Launch standalone PHP, HTML, or JavaScript test files directly with one click and live search filter.',
      'Traversal protection: Safe breadcrumb navigation with built-in path-traversal prevention safeguards.'
    ],
    codePreview: `<!-- C-Script Smart Autoindex Engine (%APPDATA%/c-script-localhost/scripts/autoindexRouter.php) -->
Host: https://myproject.test/api/
Path: C:/Users/Developer/Projects/myproject/api

[DIR]  .. (Parent Directory)
[DIR]  v1/                    Modified: Today 18:24    4.0 KB
[PHP]  quick-test.php         Modified: Today 18:25    1.8 KB  -> [Run Script]
[PHP]  webhook-stripe.php     Modified: Today 17:10    3.4 KB  -> [Run Script]
[JSON] config.local.json      Modified: Today 16:02    0.9 KB  -> [Open File]`,
    terminalTitle: 'c-script-autoindex • status: active',
    terminalOutput: `[Autoindex Engine] 📂 Virtual Host: https://myproject.test/api/
Root File Check: index.php [NOT FOUND] -> Autoindex Activated
Total Items: 12 files, 3 folders (Indexed in 1.4ms)
Security: Directory traversal guard passed (Within project root)`
  },
  nginx: {
    title: 'Standalone NGINX, Auto-Start & Wildcard SSL',
    subtitle: 'Clean .test domains that auto-start NGINX on site launch with live sidebar status monitoring.',
    badge: 'Auto-Start & Status Pill',
    details: [
      'Auto-Start on Site Launch: Starting any local site automatically boots NGINX, syncs Windows hosts, and updates reverse proxy rules.',
      'Real-Time Sidebar Status Pill: Monitor NGINX state (🟢 NGINX: 80 / 🟡 NGINX: off) directly from the sidebar footer on every screen.',
      'Generate trusted .test wildcard HTTPS certificates with mkcert after confirmation; self-signed certificates remain the automatic fallback.',
      'Choose per-site built-in PHP or a dedicated NGINX FastCGI worker when the selected PHP build includes php-cgi.exe.',
      'Reloads target the app-managed NGINX master only and are skipped when the generated proxy configuration is unchanged.'
    ],
    codePreview: `# Automated C-Script NGINX Virtual Host
server {
    listen 80;
    listen 443 ssl http2;
    server_name myproject.test *.myproject.test;
    root "C:/Users/Developer/Projects/myproject";

    ssl_certificate "C:/Users/.../AppData/Roaming/c-script-localhost/ssl/wildcard.test.crt";
    ssl_certificate_key "C:/Users/.../AppData/Roaming/c-script-localhost/ssl/wildcard.test.key";

    location / {
        proxy_pass http://127.0.0.1:8000;
        proxy_set_header Host $host;
    }
}`,
    terminalTitle: 'nginx -t && nginx -s reload',
    terminalOutput: `[Site Launch] Auto-starting NGINX Web Server & syncing Windows hosts...
🟢 Sidebar Status Pill: NGINX: 80 (Active)
🔒 SSL Certificate: *.test valid until 2036 (Local Root CA Trusted)
🌐 Proxy Route: https://myproject.test -> 127.0.0.1:8000`
  },
  database: {
    title: 'SQL Editor, MariaDB Version Manager & Recovery',
    subtitle: 'Edit long SQL scripts, inspect schema, and maintain MariaDB versions with backup-protected updates.',
    badge: 'Database maintenance • v1.2.21+',
    details: [
      'The editor no longer clips or turns blank/black past the initial viewport, and very large scripts remain editable without an artificial size limit.',
      'Synchronized line numbers cover every physical source line; unwrapped long lines scroll horizontally while numbers stay aligned.',
      'Changes autosave after a short delay; Ctrl+S saves the current file and Ctrl+Shift+S opens Save As.',
      'Untitled queries are stored as recovery drafts and restored after an interrupted session; closing waits for pending writes.',
      'Select a stable MariaDB release and update app-managed instances only after a complete backup; failures restore the previous runtime and downgrades are blocked.'
    ],
    codePreview: `-- Long SQL files stay visible and line-numbered
SELECT E1.Name,
       (SELECT COUNT(*)
          FROM employee E2
         WHERE E2.manager_id = E1.id) AS report_count
FROM employee E1
WHERE E1.active = 1;`,
    terminalTitle: 'sql-editor • autosave & long-file status',
    terminalOutput: `Editor: 18,432 lines • highlighting fallback active
[Line Numbers] Synchronized with physical source lines
[Autosave] Saved • recovery draft available
[Scroll] Horizontal • source lines do not wrap
[Share Site] Local origin verified • Cloudflare edge ready`
  },
  tunnel: {
    title: 'Reliable Share Site Tunnels',
    subtitle: 'Reliable localhost.run URL detection, safer terminal parsing, and optional one-click ngrok setup.',
    badge: 'Updated in v1.2.19',
    details: [
      'Zero port-forwarding or router configuration needed.',
      'ngrok authtokens can be saved with Windows user encryption and reused; plaintext fallback is never used.',
      'Users can check saved-token status or forget the encrypted token at any time.',
      'Invalid tokens are not saved; Cloudflare Quick Tunnels remain available without an ngrok token.',
    ],
    codePreview: `# Share Site Tunnel Live Status
Site: http://cms.test
Local Port: 8000
Public HTTPS URL: https://cms-preview-9821.trycloudflare.com

Incoming Requests:
[200 OK] GET /api/v1/checkout (Client IP: 142.250.190.46)
[200 OK] POST /webhooks/hitpay (Payload: 2.4 KB verified)
[200 OK] GET /assets/app.css`,
    terminalTitle: 'share-site • tunnel active',
    terminalOutput: `+------------------------------------------------------------------------------------+
|  localhost.run public URL detected before QR banner output                        |
|  https://c-script-demo-preview.localhost.run                                      |
+------------------------------------------------------------------------------------+
ANSI-clean output • OSC-8 links supported • admin.localhost.run rejected.`
  },
  mail: {
    title: 'Local SMTP Mail Catcher & Email Inspector',
    subtitle: 'Catch all outgoing emails from PHP mail() and SMTP on port 1025. Zero accidental spam.',
    badge: 'Local Mailbox',
    details: [
      'Built-in lightweight SMTP server listening on 127.0.0.1:1025.',
      'Catches emails instantly from WordPress, Laravel mailers, Symfony, and raw mail().',
      'Live email viewer: inspect HTML rendering, plain text, headers, MIME types, and attachments.',
      '1-Click clear or export emails as .eml files for debugging.'
    ],
    codePreview: `// Laravel config/mail.php
'smtp' => [
    'transport' => 'smtp',
    'host' => '127.0.0.1',
    'port' => 1025,
    'encryption' => null,
    'username' => null,
    'password' => null,
],

// PHP native test
mail('user@example.com', 'Welcome to C-Script!', 'Your local test email has arrived.');`,
    terminalTitle: 'mailcatcher • port 1025',
    terminalOutput: `[SMTP:1025] 📥 New message received from: noreply@myproject.test
Recipient: customer@gmail.com
Subject: Order #10492 Confirmation
Format: HTML (with embedded CSS) + Plain Text fallback
Size: 14.2 KB | Attachments: invoice_10492.pdf`
  },
  operations: {
    title: 'System Tray, Live Logs & Local Networking',
    subtitle: 'Control services and sites quickly, diagnose live output, and keep local domains reachable through desktop proxies.',
    badge: 'Built-in Windows Developer Utilities',
    details: [
      'Tray menu offers per-service Start/Stop, Start All/Stop All, running-site shortcuts, and a link to Server Logs.',
      'Server Logs streams app-managed NGINX access/error, MariaDB/MySQL, and per-site PHP logs; detects file rotation and newly created logs.',
      'Embedded Web View bypasses system proxies for loopback, .test, and .localhost automatically.',
      'Settings can add local addresses and registered site domains to the current-user Windows proxy bypass list while preserving existing entries.',
      'Open a running site through its direct loopback port, or copy NekoBox TUN Direct rules when using transparent routing.',
      'Use the app-managed local SMTP inbox, database viewer, themes, dashboard indicators, and Ctrl+K command palette.'
    ],
    codePreview: `# Desktop diagnostics & local network
Tray: NGINX • Database • PHP • Sites
Logs: NGINX / MariaDB / per-site PHP (live)
Web View: proxy-bypassed for .test / loopback
Proxy: current-user overrides preserved
NekoBox: copy Direct domain rules`,
    terminalTitle: 'c-script • system tools',
    terminalOutput: `[Tray] Start/Stop All • site shortcuts • Server Logs
[Logs] NGINX, database and PHP tails are live
[Proxy] .test domains bypass Windows proxy
[Direct] Site can open on its loopback port
[Routing] NekoBox Direct rules ready to copy`
  },
  ports: {
    title: 'Port Listener & Conflict Diagnostics',
    subtitle: 'Check local service ports and identify potential conflicts while setting up your development environment.',
    badge: 'Port Diagnostics',
    details: [
      'Inspect port usage to help diagnose collisions involving local web and database services.',
      'Identify listeners that may be occupying a port needed by a development service.',
      'Use the port view alongside the service dashboard when troubleshooting a failed startup.'
    ],
    codePreview: `# Local development port diagnostics
Web services: inspect active listeners
Database: inspect local port usage
Action: identify a conflicting process before troubleshooting startup`,
    terminalTitle: 'c-script-ports • diagnostic',
    terminalOutput: `[Port Diagnostics] Local listeners and potential conflicts are available for review.\nUse the service dashboard to continue troubleshooting.`
  }
};

function initFeatureTabs() {
  const tabs = document.querySelectorAll('.tab-pill');
  if (!tabs.length) return;

  const titleEl = document.getElementById('feature-tab-title');
  const subtitleEl = document.getElementById('feature-tab-subtitle');
  const badgeEl = document.getElementById('feature-tab-badge');
  const listEl = document.getElementById('feature-tab-list');
  const codeEl = document.getElementById('feature-tab-code');
  const termTitleEl = document.getElementById('feature-tab-term-title');
  const termOutEl = document.getElementById('feature-tab-term-output');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const key = tab.dataset.feature;
      if (!key || !FEATURE_DATA[key]) return;

      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      const data = FEATURE_DATA[key];
      if (titleEl) titleEl.innerText = data.title;
      if (subtitleEl) subtitleEl.innerText = data.subtitle;
      if (badgeEl) badgeEl.innerText = data.badge;

      if (listEl) {
        listEl.innerHTML = data.details.map(d => `
          <li class="flex items-start gap-3">
            <span class="w-5 h-5 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">✓</span>
            <span class="text-slate-600 text-sm leading-relaxed">${d}</span>
          </li>
        `).join('');
      }

      if (codeEl) codeEl.innerText = data.codePreview;
      if (termTitleEl) termTitleEl.innerText = data.terminalTitle;
      if (termOutEl) termOutEl.innerText = data.terminalOutput;
    });
  });
}

/* --------------------------------------------------------------------------
   4. Marketing Video Showcase Player (Autoplay & Audio Lifecycle)
   -------------------------------------------------------------------------- */
function initVideoPlayer() {
  const video = document.getElementById('c-script-marketing-video');
  if (!video) return;

  // Ensure initial mute state is synchronized
  video.muted = true;
  if (typeof window.updateVideoMuteUI === 'function') {
    window.updateVideoMuteUI(true);
  }

  // Attempt Autoplay
  const playPromise = video.play();
  if (playPromise !== undefined) {
    playPromise.catch(() => {
      // Fallback: start on first user interaction if browser blocked pure autoplay
      const startOnInteract = () => {
        video.play().catch(() => {});
        window.removeEventListener('click', startOnInteract);
        window.removeEventListener('touchstart', startOnInteract);
      };
      window.addEventListener('click', startOnInteract, { once: true });
      window.addEventListener('touchstart', startOnInteract, { once: true });
    });
  }

  // Keep playing on loop smoothly
  video.addEventListener('ended', () => {
    video.currentTime = 0;
    video.play().catch(() => {});
  });
}

/* --------------------------------------------------------------------------
   5. Copy Command Box & Download Handlers
   -------------------------------------------------------------------------- */
function initCopyButtons() {
  const copyButtons = document.querySelectorAll('.btn-copy-command');
  copyButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const textToCopy = btn.dataset.copyText || btn.previousElementSibling?.innerText;
      if (!textToCopy) return;

      navigator.clipboard.writeText(textToCopy).then(() => {
        const origText = btn.innerHTML;
        btn.innerHTML = `
          <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
          </svg>
          <span class="text-emerald-400 font-semibold">Copied!</span>
        `;
        showToast('Command copied to clipboard!', 'copy');

        setTimeout(() => {
          btn.innerHTML = origText;
        }, 2200);
      }).catch(() => {
        showToast('Could not copy text.', 'warn');
      });
    });
  });
}

/* --------------------------------------------------------------------------
   6. FAQ Accordion
   -------------------------------------------------------------------------- */
function initFaqAccordion() {
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(item => {
    const trigger = item.querySelector('.faq-trigger');
    const content = item.querySelector('.faq-content');
    const icon = item.querySelector('.faq-icon');

    if (!trigger || !content) return;

    trigger.addEventListener('click', () => {
      const isOpen = !content.classList.contains('hidden');

      // Close all other FAQs
      faqItems.forEach(other => {
        if (other !== item) {
          other.querySelector('.faq-content')?.classList.add('hidden');
          const otherIcon = other.querySelector('.faq-icon');
          if (otherIcon) otherIcon.style.transform = 'rotate(0deg)';
        }
      });

      if (isOpen) {
        content.classList.add('hidden');
        if (icon) icon.style.transform = 'rotate(0deg)';
      } else {
        content.classList.remove('hidden');
        if (icon) icon.style.transform = 'rotate(180deg)';
      }
    });
  });
}

/* --------------------------------------------------------------------------
   7. Platform "Coming Soon" Modal (macOS & Linux)
   -------------------------------------------------------------------------- */
function initPlatformNotificationModal() {
  const modal = document.getElementById('notify-modal');
  const closeBtn = document.getElementById('close-modal-btn');
  const osTargetSpan = document.getElementById('modal-os-name');
  const form = document.getElementById('notify-form');

  const comingSoonBtns = document.querySelectorAll('.btn-coming-soon');
  comingSoonBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const os = btn.dataset.os || 'your platform';
      if (osTargetSpan) osTargetSpan.innerText = os;
      if (modal) modal.classList.remove('hidden');
    });
  });

  if (closeBtn && modal) {
    closeBtn.addEventListener('click', () => {
      modal.classList.add('hidden');
    });
  }

  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) modal.classList.add('hidden');
    });
  }

  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const emailInput = form.querySelector('input[type="email"]');
      const email = emailInput ? emailInput.value : '';
      if (!email) return;

      if (modal) modal.classList.add('hidden');
      showToast(`Thank you! We'll notify ${email} the moment this build goes live!`, 'success');
      form.reset();
    });
  }
}

/* --------------------------------------------------------------------------
   8. Smooth Anchor Scrolling
   -------------------------------------------------------------------------- */
function initSmoothScroll() {
  const anchorLinks = document.querySelectorAll('a[href^="#"]');
  anchorLinks.forEach(link => {
    link.addEventListener('click', (e) => {
      const targetId = link.getAttribute('href').substring(1);
      if (!targetId) return;
      const target = document.getElementById(targetId);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
}
