<!-- Bento Grid & Core Capabilities -->
<section id="features" class="py-24 bg-slate-50/50 border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Section Header -->
    <div class="text-center max-w-3xl mx-auto mb-16">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-700 uppercase tracking-wider mb-4">
        <span>Engineered for Windows</span>
      </div>
      <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight-title text-slate-900 mb-4">
        Built by Windows Developers, for Windows Developers.
      </h2>
      <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
        Stop fighting with WSL2 RAM spikes, broken virtual host paths, and conflicting port 80 services. C-Script brings PHP, NGINX, MariaDB, and a complete Node.js project workflow into one native Windows environment.
      </p>
    </div>

    <!-- Bento Grid Layout -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

      <!-- Card 1: Multi-Version PHP & Security Monitor (Span 2 on lg) -->
      <div class="card-saas p-8 lg:col-span-2 flex flex-col justify-between border-2 border-indigo-400/50 bg-gradient-to-b from-indigo-50/20 via-white to-white relative overflow-hidden group">
        <div class="absolute top-4 right-4">
          <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-800 border border-indigo-200">
            <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 animate-pulse"></span>
            <span>PHP security tools since v1.2.6</span>
          </span>
        </div>
        <div>
          <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
            </svg>
          </div>
          <span class="text-xs font-bold tracking-wider text-indigo-600 uppercase">Proactive Security &amp; Independent Runtimes</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">
            Multi-Version PHP Engine, Smart Repair, Security Monitor &amp; SHA-256 Downloader
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-6">
            Easily toggle between PHP 8.1, 8.2, 8.3, 8.4, and 8.5. C-Script checks the official <code class="text-xs bg-slate-100 px-1.5 py-0.5 rounded text-slate-800">windows.php.net</code> release catalog every 6 hours, flags outdated, security-only, or EOL runtimes, and installs SHA-256 verified updates. v1.2.19 adds Smart Repair with config backups, PHP runtime/config diagnostics, safe extension and loader fixes, plus explicit approval for risky changes.
          </p>
        </div>

        <!-- Visual Pill Badges -->
        <div class="flex flex-wrap items-center gap-2 pt-4 border-t border-slate-100">
          <span class="px-2.5 py-1 rounded-md bg-indigo-600 text-white font-mono text-xs font-semibold">PHP 8.5.11 (Latest Stable)</span>
          <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 font-mono text-xs font-semibold">PHP 8.4 (Stable)</span>
          <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 font-mono text-xs font-semibold">PHP 8.3 (Supported)</span>
          <span class="px-2.5 py-1 rounded-md bg-amber-50 text-amber-800 border border-amber-200 font-mono text-xs font-semibold">PHP 8.2 (Security-Only)</span>
          <span class="px-2.5 py-1 rounded-md bg-rose-50 text-rose-700 border border-rose-200 font-mono text-xs font-semibold">PHP 8.1 (EOL Alert)</span>
          <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 font-mono text-xs font-semibold">✓ SHA-256 Verified</span>
        </div>
      </div>

      <!-- Card 2: Smart Developer Directory Indexing -->
      <div class="card-saas p-8 flex flex-col justify-between border border-emerald-300/70 bg-gradient-to-b from-emerald-50/20 via-white to-white relative overflow-hidden group">
        <div class="absolute top-4 right-4">
          <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
            <span>v1.2+ Core</span>
          </span>
        </div>
        <div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
            </svg>
          </div>
          <span class="text-xs font-bold tracking-wider text-emerald-600 uppercase">Rapid File Exploration</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">
            Smart Directory Indexing (Autoindex)
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-4">
            No <code class="text-xs bg-slate-100 px-1 py-0.5 rounded text-slate-800">index.php</code>? No 403 Forbidden! Native AppData <code class="text-xs bg-slate-100 px-1 py-0.5 rounded text-slate-800">autoindexRouter.php</code> renders a fast directory explorer with 1-click PHP execution, breadcrumbs, and live search.
          </p>
        </div>
        <div class="text-xs font-medium text-emerald-700 flex items-center gap-1.5 pt-4 border-t border-slate-100">
          <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          <span>Click-to-run scripts • Traversal protected</span>
        </div>
      </div>

      <!-- Card 3: Zero Port Clutter NGINX & Live Sidebar Status -->
      <div class="card-saas p-8 flex flex-col justify-between border-2 border-blue-400/40 bg-gradient-to-b from-blue-50/20 via-white to-white relative overflow-hidden">
        <div class="absolute top-4 right-4">
          <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
            <span>Updated v1.2.5</span>
          </span>
        </div>
        <div>
          <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
            </svg>
          </div>
          <span class="text-xs font-bold tracking-wider text-blue-600 uppercase">Auto-Start &amp; Live Status</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">
            Clean .test Domains, Wildcard SSL &amp; NGINX Status Pill
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-4">
            Starting a site launches managed NGINX, syncs the Windows <code class="text-xs bg-slate-100 px-1.5 py-0.5 rounded text-slate-800">hosts</code> file, and routes its <code>.test</code> domain. Smart Repair backs up and validates NGINX fixes. Use mkcert for an explicitly approved, Windows-trusted wildcard certificate; self-signed HTTPS remains the fallback. Choose the compatible built-in PHP server or a dedicated per-site NGINX FastCGI worker when <code>php-cgi.exe</code> is available.
          </p>
        </div>
        <div class="text-xs font-medium text-emerald-600 flex items-center gap-1.5 pt-4 border-t border-slate-100">
          <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
          <span>Auto-starts on site launch • Trusted HTTPS setup available</span>
        </div>
      </div>

      <!-- Card 4: Cloudflare Public Tunnel -->
      <div class="card-saas p-8 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-xl bg-cyan-50 border border-cyan-100 flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
          </div>
          <span class="text-xs font-bold tracking-wider text-cyan-600 uppercase">Zero Port Forwarding</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">
            Reliable Share Site Tunnels
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-4">
            Share Site supports Cloudflare and optional ngrok tunnels. v1.2.19 securely stores a successfully used ngrok authtoken with Windows user encryption, reuses it for later tunnels, and provides controls to check or forget it—never falling back to plaintext storage. Earlier releases improved local validation, tunnel URL detection, and ngrok setup.
          </p>
        </div>
        <div class="text-xs font-mono text-slate-500 bg-slate-50 p-2.5 rounded-lg border border-slate-200">
          localhost.run + Cloudflare • Optional ngrok
        </div>
      </div>

      <!-- Card 5: Seamless 1-Click Auto Updates & 6-Hour Security Checks (Updated v1.2.7) -->
      <div class="card-saas p-8 flex flex-col justify-between border-2 border-indigo-400/40 bg-gradient-to-b from-indigo-50/20 via-white to-white relative overflow-hidden group">
        <div class="absolute top-4 right-4">
          <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-800 border border-indigo-200">
            <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 animate-pulse"></span>
            <span>Updated v1.2.7</span>
          </span>
        </div>
        <div>
          <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
          </div>
          <span class="text-xs font-bold tracking-wider text-indigo-600 uppercase">Frictionless Upgrades</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">
            6-Hour Update Checks &amp; 1-Click Background Updater
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-4">
            Checks for C-Script updates every 6 hours and immediately when internet connectivity returns. Download and install updates in the background with one click while keeping your <code class="text-xs bg-slate-100 px-1 py-0.5 rounded text-slate-800">%APPDATA%</code> sites and databases untouched.
          </p>
        </div>
        <div class="text-xs font-medium text-indigo-700 flex items-center gap-1.5 pt-4 border-t border-slate-100">
          <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
          <span>6h &amp; On-Reconnect Checks • Post-Update Release Modal</span>
        </div>
      </div>

      <!-- Card 6: Database Studio & ER Visualizer (Span 2 on lg) -->
      <div class="card-saas p-8 lg:col-span-2 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
            </svg>
          </div>
          <span class="text-xs font-bold tracking-wider text-amber-600 uppercase">Database Intelligence</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">
            Full-Length SQL Editor, Autosave &amp; Recovery
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-6">
            Includes a built-in portable MariaDB 11.4 server and auto-detects existing MySQL 8.x services on port 3306. 
            Long scripts remain visible and editable beyond the initial viewport—no artificial size limit. Synchronized line numbers stay aligned with unwrapped source lines during horizontal scrolling. SQL changes autosave, Ctrl+S saves directly, Save As is available, and untitled drafts can be recovered after interruptions. Earlier releases also added nested/self-JOIN autocomplete and column, index, and schema editing.
          </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-4 border-t border-slate-100 text-xs font-medium text-slate-700">
          <div class="flex items-center gap-2">
            <span class="text-emerald-500 font-bold">✓</span> Visual Table Editor
          </div>
          <div class="flex items-center gap-2">
            <span class="text-emerald-500 font-bold">✓</span> Synchronized Line Numbers
          </div>
          <div class="flex items-center gap-2">
            <span class="text-emerald-500 font-bold">✓</span> Interactive ER Diagram
          </div>
          <div class="flex items-center gap-2">
            <span class="text-emerald-500 font-bold">✓</span> Autosave &amp; Draft Recovery
          </div>
          <div class="flex items-center gap-2">
            <span class="text-emerald-500 font-bold">✓</span> Schema-Aware Mock Data
          </div>
          <div class="flex items-center gap-2">
            <span class="text-emerald-500 font-bold">✓</span> 4-Second Auto Refresh
          </div>
        </div>
      </div>

      <!-- Card 7: Local Mail Catcher -->
      <div class="card-saas p-8 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-xl bg-purple-50 border border-purple-100 flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
          </div>
          <span class="text-xs font-bold tracking-wider text-purple-600 uppercase">Safe Testing</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">
            Mailpit-Compatible Local Inbox (Port 1025)
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-4">
            Captures SMTP mail in the embedded inbox with multipart message handling, HTML previews, plain text, headers, and attachments—without a separate Mailpit or Docker service.
          </p>
        </div>
        <div class="text-xs font-medium text-purple-700 bg-purple-50 px-3 py-1.5 rounded-lg border border-purple-100">
          Auto-configured for WordPress &amp; Laravel
        </div>
      </div>

      <!-- Card 8: Laravel Workflows (Expanded in v1.2.7) -->
      <div class="card-saas p-8 flex flex-col justify-between border-2 border-emerald-400/50 bg-gradient-to-b from-emerald-50/25 via-white to-white relative overflow-hidden">
        <div class="absolute top-4 right-4">
          <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
            <span>Expanded in v1.2.7</span>
          </span>
        </div>
        <div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
            </svg>
          </div>
          <span class="text-xs font-bold tracking-wider text-emerald-600 uppercase">Zero-Config Frameworks</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">
            Laravel Project Setup, Artisan &amp; Vite/HMR
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-4">
            Create Laravel projects with Composer from Add Site. The app verifies the project and dependencies before registering it, checks/downloads Composer safely when needed, streams supported Artisan migrations, seeds, cache clears, and queue workers, and automatically proxies Vite/HMR through the site’s <code>.test</code> domain.
          </p>
        </div>
        <div class="text-xs font-medium text-emerald-700 flex items-center gap-1.5 pt-4 border-t border-slate-100">
          <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
          <span>Composer setup • Artisan commands • Vite/HMR proxy</span>
        </div>
      </div>

      <!-- Card: Node.js Project Ecosystem (v1.2.22+) -->
      <div class="card-saas p-8 lg:col-span-2 flex flex-col justify-between border-2 border-emerald-400/40 bg-gradient-to-b from-emerald-50/20 via-white to-white relative overflow-hidden">
        <div class="absolute top-4 right-4">
          <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Expanded v1.2.22–1.2.25</span>
        </div>
        <div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center mb-6 shadow-sm text-emerald-700 text-xl">⬢</div>
          <span class="text-xs font-bold tracking-wider text-emerald-700 uppercase">Node.js Projects</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">Managed Node Runtimes, Reliable Previews &amp; Package Manager</h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-5">Install and select verified Node.js runtimes; create Vite, Next.js, and Express projects; import GitHub starters; and save reusable templates. Run project scripts in scoped environments and manage dependencies and framework components. Build-first previews wait for readiness and open in Web View. Inspect CPU and memory use, search bounded process logs, restart crashes with loop protection, and stop complete process trees. v1.2.25 adds interactive console input and clearer recovery for failed project creation.</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t border-slate-100 text-xs font-medium text-slate-700">
          <span>✓ Tailwind &amp; TypeScript</span><span>✓ ESLint &amp; Prettier</span>
          <span>✓ Vitest &amp; React Router</span><span>✓ Search / update / uninstall</span>
        </div>
      </div>

      <!-- Card: MariaDB Version Manager -->
      <div class="card-saas p-8 flex flex-col justify-between border-2 border-amber-300/70 bg-gradient-to-b from-amber-50/20 via-white to-white">
        <div>
          <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center mb-6 shadow-sm text-amber-700 text-xl">▤</div>
          <span class="text-xs font-bold tracking-wider text-amber-700 uppercase">Database Maintenance</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">Backup-Protected MariaDB Version Manager</h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-4">View installed database versions, check the official stable catalog, and update app-managed MariaDB only after a complete logical backup. The updater verifies binaries, preserves data/configuration, blocks downgrades and externally managed MySQL services, and restores the previous runtime if validation fails.</p>
        </div>
        <div class="text-xs font-medium text-amber-800 bg-amber-50 px-3 py-1.5 rounded-lg border border-amber-100">Backup before update • Verified startup • Automatic rollback</div>
      </div>

      <!-- Card 9: Port Diagnostics -->
      <div class="card-saas p-8 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
          </div>
          <span class="text-xs font-bold tracking-wider text-rose-600 uppercase">Smart Port Scope</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">
            Port Listener &amp; Conflict Detection
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-4">
            Inspect listeners and identify processes occupying development ports before starting local services. The panel also detects port conflicts and helps you diagnose likely service collisions.
          </p>
        </div>
        <div class="text-xs font-medium text-rose-700 bg-rose-50 px-3 py-1.5 rounded-lg border border-rose-100">
          Port listener visibility • Conflict diagnostics
        </div>
      </div>

      <!-- Card 10: Command Palette -->
      <div class="card-saas p-8 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
          </div>
          <span class="text-xs font-bold tracking-wider text-slate-700 uppercase">Power-User Workflow</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">
            Keyboard-First Command Palette (<kbd class="px-2 py-0.5 bg-slate-100 border border-slate-300 rounded text-xs font-mono text-slate-700 font-bold">Ctrl + K</kbd>)
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-4">
            Never reach for your mouse. Press <kbd class="px-1.5 py-0.5 bg-slate-100 border border-slate-200 rounded text-xs font-mono">Ctrl + K</kbd> to jump between sites, restart NGINX, toggle PHP versions, open terminal in project directory, or edit <code class="text-xs bg-slate-100 px-1 rounded">php.ini</code> in VS Code.
          </p>
        </div>
        <div class="flex items-center gap-3 text-xs text-slate-500 font-mono pt-4 border-t border-slate-100">
          <span>Themes: Dark, Dracula, Nord, Monokai</span>
        </div>
      </div>

      <!-- Card 11: Local Development Operations (New in v1.2.7) -->
      <div class="card-saas p-8 flex flex-col justify-between border-2 border-violet-400/40 bg-gradient-to-b from-violet-50/20 via-white to-white relative overflow-hidden">
        <div class="absolute top-4 right-4">
          <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-violet-100 text-violet-800 border border-violet-200">New in v1.2.7</span>
        </div>
        <div>
          <div class="w-12 h-12 rounded-xl bg-violet-50 border border-violet-100 flex items-center justify-center mb-6 shadow-sm text-violet-600 text-xl">⚙</div>
          <span class="text-xs font-bold tracking-wider text-violet-600 uppercase">Developer Operations</span>
          <h3 class="text-xl font-bold text-slate-900 mt-1 mb-3">Live Logs, Tray Controls &amp; Local Networking</h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-4">Use the system tray to start/stop NGINX, the database, PHP, or individual sites. Server Logs tails NGINX access/error, MariaDB/MySQL, and per-site PHP logs live, detects rotation, and discovers new files. Settings can add local domains to the Windows proxy bypass list; sites also offer direct-loopback-port access.</p>
        </div>
        <div class="text-xs font-medium text-violet-700 bg-violet-50 px-3 py-1.5 rounded-lg border border-violet-100">Live diagnostics • Trusted local HTTPS • FastCGI</div>
      </div>

    </div>

  </div>
</section>
