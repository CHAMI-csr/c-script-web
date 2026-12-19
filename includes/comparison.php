<!-- Comparison Matrix Section -->
<section id="comparison" class="py-24 bg-slate-50/50 border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="text-center max-w-3xl mx-auto mb-16">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-200/80 border border-slate-300 text-xs font-bold text-slate-700 uppercase tracking-wider mb-4">
        <span>Direct Comparison</span>
      </div>
      <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight-title text-slate-900 mb-4">
        Why Windows Developers Are Switching to C-Script.
      </h2>
      <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
        See how C-Script compares against legacy stacks and heavy containerized setups.
      </p>
    </div>

    <!-- Comparison Table Card -->
    <div class="card-saas overflow-hidden shadow-xl border border-slate-200">
      <div class="overflow-x-auto">
        <table class="w-full text-left comparison-table text-sm">
          <thead>
            <tr class="bg-slate-100/80 text-xs font-bold uppercase tracking-wider text-slate-600 border-b border-slate-200">
              <th class="py-4 px-6">Capability</th>
              <th class="py-4 px-6 text-indigo-700 bg-indigo-50/60 font-extrabold">C-Script LocalHost</th>
              <th class="py-4 px-6 text-slate-700">XAMPP / WAMP</th>
              <th class="py-4 px-6 text-slate-700">Laragon</th>
              <th class="py-4 px-6 text-slate-700">Docker Desktop</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200 text-slate-700">

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Cold Boot Time</td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">&lt; 1 Second</td>
              <td class="py-4 px-6 text-slate-500">8 – 12 Seconds</td>
              <td class="py-4 px-6 text-slate-500">4 – 6 Seconds</td>
              <td class="py-4 px-6 text-rose-500">45 – 90 Seconds</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Idle RAM Footprint</td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">~45 MB</td>
              <td class="py-4 px-6 text-slate-500">~180 MB</td>
              <td class="py-4 px-6 text-slate-500">~140 MB</td>
              <td class="py-4 px-6 text-rose-500">4.5 GB – 6.0 GB (WSL2)</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Multi-PHP Version Switcher</td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">1-Click Instant (8.1 – 8.5.11)</td>
              <td class="py-4 px-6 text-rose-500">Manual zip extraction</td>
              <td class="py-4 px-6 text-slate-500">Requires App Restart</td>
              <td class="py-4 px-6 text-slate-500">Rebuild Dockerfile</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">
                PHP Security Monitoring &amp; SHA-256
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-800">Since v1.2.6</span>
              </td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">6h Catalog Sync, EOL Alerts &amp; SHA-256</td>
              <td class="py-4 px-6 text-rose-500">None (Silent outdated PHP)</td>
              <td class="py-4 px-6 text-rose-500">None (Manual zip replacement)</td>
              <td class="py-4 px-6 text-slate-500">Manual image tag pulls</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Local Wildcard SSL (*.test) <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">Improved v1.2.8</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Automatic, Repaired &amp; Safely Reloaded</td>
              <td class="py-4 px-6 text-rose-500">Manual openssl.exe config</td>
              <td class="py-4 px-6 text-slate-500">Self-signed browser warnings</td>
              <td class="py-4 px-6 text-slate-500">Manual mkcert setup</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">
                Laravel 11 &amp; <code class="text-xs font-mono">public/</code> Auto-Routing
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">v1.2.5+</span>
              </td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Auto public/ &amp; server.php + Folder Naming</td>
              <td class="py-4 px-6 text-rose-500">Manual httpd-vhosts.conf</td>
              <td class="py-4 px-6 text-slate-500">Manual root change on custom folders</td>
              <td class="py-4 px-6 text-slate-500">Manual nginx.conf container mount</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">
                Developer Directory Indexing
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">v1.2+</span>
              </td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Modern UI with 1-Click Run &amp; Search</td>
              <td class="py-4 px-6 text-rose-500">1990s Apache table or 403</td>
              <td class="py-4 px-6 text-slate-500">Plain listing or 403</td>
              <td class="py-4 px-6 text-slate-500">Manual container config</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">
                1-Click Background Auto-Updates
                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-800">Updated v1.2.7</span>
              </td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">6h &amp; Reconnect Checks + Reliable 1-Click Updater</td>
              <td class="py-4 px-6 text-rose-500">Manual reinstall &amp; data backup</td>
              <td class="py-4 px-6 text-rose-500">Manual zip / installer replacement</td>
              <td class="py-4 px-6 text-slate-500">Heavy engine updates &amp; restarts</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Laravel Workflows &amp; Vite/HMR <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">New v1.2.7</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Composer Setup, Artisan &amp; Local HMR Proxy</td>
              <td class="py-4 px-6 text-slate-500">Manual Composer and proxy setup</td>
              <td class="py-4 px-6 text-slate-500">Manual project and HMR configuration</td>
              <td class="py-4 px-6 text-slate-500">Manual service wiring</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Integrated phpMyAdmin &amp; SQL Tools <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">New v1.2.7</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Integrated phpMyAdmin + SQL Editor</td>
              <td class="py-4 px-6 text-slate-500">Separate installation</td>
              <td class="py-4 px-6 text-slate-500">External database tools</td>
              <td class="py-4 px-6 text-slate-500">Separate container / client</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Schema-Aware Mock Data &amp; Auto-Refresh <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">Since v1.2.8</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Constraint-Aware Data + 4s Refresh</td>
              <td class="py-4 px-6 text-slate-500">Manual SQL fixtures / refresh</td>
              <td class="py-4 px-6 text-slate-500">Manual data entry / refresh</td>
              <td class="py-4 px-6 text-slate-500">Separate seed scripts / tools</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">SQL Statement &amp; Script Workflows <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">v1.2.9</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Statement/Run All, DELIMITER, Collapsible Results</td>
              <td class="py-4 px-6 text-slate-500">Manual queries / external tools</td>
              <td class="py-4 px-6 text-slate-500">External editor required</td>
              <td class="py-4 px-6 text-slate-500">CLI scripts / separate SQL client</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Resizable Panels &amp; Saved Workspace <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">Since v1.2.10</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Resizable Sidebar, DB Tree &amp; SQL Results</td>
              <td class="py-4 px-6 text-slate-500">Separate windows / fixed panes</td>
              <td class="py-4 px-6 text-slate-500">Fixed database and editor layouts</td>
              <td class="py-4 px-6 text-slate-500">Manual editor/window arrangement</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Column-Aware SQL Autocomplete <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">Since v1.2.11</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Schema, JOIN, Alias &amp; Context Aware</td>
              <td class="py-4 px-6 text-slate-500">Basic table / keyword completion</td>
              <td class="py-4 px-6 text-slate-500">External editor / database tool</td>
              <td class="py-4 px-6 text-slate-500">External SQL client required</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Nested &amp; Self-JOIN SQL Autocomplete <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">Since v1.2.14</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Correlated Aliases + Stable Suggestions</td>
              <td class="py-4 px-6 text-slate-500">Basic keyword / table completion</td>
              <td class="py-4 px-6 text-slate-500">Basic editor completion</td>
              <td class="py-4 px-6 text-slate-500">Separate SQL IDE required</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Long SQL Editor, Line Numbers &amp; Autosave <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">New v1.2.15</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Unclipped Scripts + Recovery Drafts</td>
              <td class="py-4 px-6 text-slate-500">Editor/tool dependent</td>
              <td class="py-4 px-6 text-slate-500">External editor dependent</td>
              <td class="py-4 px-6 text-slate-500">External editor / manual saves</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Reliable Share Site Tunnels <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">Since v1.2.16</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Local Validation + Edge-Ready URLs + Fallback</td>
              <td class="py-4 px-6 text-slate-500">Manual provider setup</td>
              <td class="py-4 px-6 text-slate-500">Manual tunnel configuration</td>
              <td class="py-4 px-6 text-slate-500">Manual tunnel and route setup</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">ngrok Install, Repair &amp; Retry <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">New v1.2.17</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Managed Setup + Automatic Retry</td>
              <td class="py-4 px-6 text-slate-500">Manual client setup</td>
              <td class="py-4 px-6 text-slate-500">Manual client setup</td>
              <td class="py-4 px-6 text-slate-500">Manual client setup</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">localhost.run Output &amp; URL Detection <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">New v1.2.18</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">ANSI-Safe Parsing + Banner-Proof URLs</td>
              <td class="py-4 px-6 text-slate-500">Manual output parsing</td>
              <td class="py-4 px-6 text-slate-500">Manual output parsing</td>
              <td class="py-4 px-6 text-slate-500">Manual output parsing</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Encrypted ngrok Tokens &amp; PHP/NGINX Smart Repair <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">Since v1.2.19</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Windows-Encrypted Secrets + Backed-Up Repairs</td>
              <td class="py-4 px-6 text-slate-500">Manual tunnel credentials / troubleshooting</td>
              <td class="py-4 px-6 text-slate-500">Manual config repair</td>
              <td class="py-4 px-6 text-slate-500">Manual diagnostics and repair</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Backup-Protected MariaDB Version Manager <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">Since v1.2.21</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Verified Stable Updates + Automatic Rollback</td>
              <td class="py-4 px-6 text-slate-500">Manual database upgrades</td>
              <td class="py-4 px-6 text-slate-500">Manual version management</td>
              <td class="py-4 px-6 text-slate-500">Manual runtime updates</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Managed Node.js Runtime &amp; Projects <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">Since v1.2.22</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Verified Node + Vite / Next.js / Express</td>
              <td class="py-4 px-6 text-slate-500">Separate Node setup</td>
              <td class="py-4 px-6 text-slate-500">Separate runtime setup</td>
              <td class="py-4 px-6 text-slate-500">Manual Node install</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Reliable Node Build &amp; Preview <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">Since v1.2.23</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Build-First + Readiness-Checked Web View</td>
              <td class="py-4 px-6 text-slate-500">Manual preview setup</td>
              <td class="py-4 px-6 text-slate-500">Manual build and preview</td>
              <td class="py-4 px-6 text-slate-500">Manual build and preview</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Framework Components &amp; Dependency Manager <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">Since v1.2.24</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">One-Click Install + Search / Update / Uninstall</td>
              <td class="py-4 px-6 text-slate-500">Use npm in terminal</td>
              <td class="py-4 px-6 text-slate-500">Use npm in terminal</td>
              <td class="py-4 px-6 text-slate-500">Use npm in terminal</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">GitHub Starter Import &amp; Reusable Templates <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">New v1.2.25</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Safe Clone / Archive Fallback + Custom Templates</td>
              <td class="py-4 px-6 text-slate-500">Manual clone and setup</td>
              <td class="py-4 px-6 text-slate-500">Manual clone and setup</td>
              <td class="py-4 px-6 text-slate-500">Manual template management</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Interactive Node Process Console <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800">New v1.2.25</span></td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Safe, Bounded Input to Running Apps</td>
              <td class="py-4 px-6 text-slate-500">External terminal</td>
              <td class="py-4 px-6 text-slate-500">External terminal</td>
              <td class="py-4 px-6 text-slate-500">External terminal</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Instant Public Client Sharing</td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Built-in Cloudflare Tunnel</td>
              <td class="py-4 px-6 text-rose-500">None</td>
              <td class="py-4 px-6 text-rose-500">None</td>
              <td class="py-4 px-6 text-slate-500">Manual ngrok / Localtunnel</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Local SMTP Mail Catcher</td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Built-in Web Inbox (Port 1025)</td>
              <td class="py-4 px-6 text-rose-500">Fake sendmail only</td>
              <td class="py-4 px-6 text-slate-500">MailHog (Separate install)</td>
              <td class="py-4 px-6 text-slate-500">Extra Mailpit container</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Windows UAC / Elevation</td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Zero Admin Prompts</td>
              <td class="py-4 px-6 text-rose-500">Frequent UAC prompts</td>
              <td class="py-4 px-6 text-slate-500">Occasional UAC prompts</td>
              <td class="py-4 px-6 text-slate-500">Hyper-V / Admin rights</td>
            </tr>

            <tr>
              <td class="font-semibold text-slate-900 py-4 px-6">Visual ER Diagrams &amp; Migrations</td>
              <td class="bg-indigo-50/30 font-bold text-emerald-600 py-4 px-6">Included (with Laravel 11 export)</td>
              <td class="py-4 px-6 text-rose-500">None (phpMyAdmin only)</td>
              <td class="py-4 px-6 text-rose-500">None (HeidiSQL only)</td>
              <td class="py-4 px-6 text-rose-500">Requires separate DBeaver</td>
            </tr>

          </tbody>
        </table>
      </div>

      <div class="p-6 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <span class="text-xs text-slate-600">
          Ready to experience frictionless local development on Windows?
        </span>
        <a href="#downloads" class="btn-accent-modern text-xs font-bold px-5 py-2.5 rounded-lg shadow-md hover:shadow-lg transition-all">
          Download C-Script v<?php echo htmlspecialchars($appConfig['version']); ?> (Free)
        </a>
      </div>
    </div>

  </div>
</section>
