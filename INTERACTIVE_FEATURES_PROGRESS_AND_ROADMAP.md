# Shajjra Interactive Features — Progress & Roadmap Tracker

> **Last Updated:** November 24, 2026  
> **Status:** Option 1 (Completed & Live) | Option 2 (Completed & Live) | Option 3 (Documented & Ready for Next Phase)  
> **Production URLs:**  
> - Tasbeeh: [shajjra.com/tasbeeh](https://shajjra.com/tasbeeh)  
> - Memorials Directory: [shajjra.com/memorials](https://shajjra.com/memorials)  
> - Isal-e-Sawab Pillar Guide: [shajjra.com/articles/isal-e-sawab-ka-tarika-fatiha-durood-dua-for-deceased](https://shajjra.com/articles/isal-e-sawab-ka-tarika-fatiha-durood-dua-for-deceased)  
> **Production Host:** AWS EC2 (`3.111.203.129` / `/root/shajjra-new-clone`)

---

## Executive Summary

To transform Shajjra from a one-time genealogy lookup into a **daily habit** and create **viral family WhatsApp loops**, we designed and launched two major interactive engagement suites:

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                       SHAJJRA INTERACTIVE SPIRITUAL SUITE                   │
├──────────────────────┬──────────────────────┬───────────────────────────────┤
│ Option 1: [LIVE]     │ Option 2: [LIVE]     │ Option 3: [NEXT PHASE]        │
│ Online Tasbeeh &     │ Living Memorials &   │ Sufi Shajra Sharif            │
│ Global Durood Suite  │ Isal-e-Sawab Suite   │ Daily Silsila Tracker         │
│ (/tasbeeh)           │ (/memorials)         │ (/shajra-sharif-tracker)      │
└──────────────────────┴──────────────────────┴───────────────────────────────┘
```

---

## Option 1: Online Tasbeeh Counter & Global Durood Suite (COMPLETED & LIVE)

### 1.1 Overview & Live URLs
- **Main Production Route:** [`https://shajjra.com/tasbeeh`](https://shajjra.com/tasbeeh)
- **301 SEO Aliases Configured:**
  - `https://shajjra.com/digital-tasbeeh`
  - `https://shajjra.com/tasbeeh-counter`
  - `https://shajjra.com/durood-counter`
  - `https://shajjra.com/salawat-counter`
- **Homepage Integration:** Live community counter block on [`https://shajjra.com/`](https://shajjra.com/)
- **Comprehensive Guide:** [`https://shajjra.com/articles/online-tasbeeh-counter-and-tasbih-fatima-guide`](https://shajjra.com/articles/online-tasbeeh-counter-and-tasbih-fatima-guide)
- **Public Changelog Entry:** [`https://shajjra.com/changelog`](https://shajjra.com/changelog)

---

### 1.2 Delivered Features

1. **Tasbih-e-Fatima (S.A) Auto-Cycling (33-33-34):**
   - Stage 1 (1–33): `سُبْحَانَ ٱللَّٰهِ` (*SubhanAllah*)
   - Stage 2 (34–66): `ٱلْحَمْدُ لِلَّٰهِ` (*Alhamdulillah*)
   - Stage 3 (67–100): `ٱللَّٰهُ أَكْبَرُ` (*Allahu Akbar*)
   - Auto-advances through the 3 phases smoothly with phase badges and progress rings.

2. **Global Collective Durood Counter:**
   - Dedicated mode for Salawat: `اللَّهُمَّ صَلِّ عَلَىٰ مُحَمَّدٍ وَآلِ مُحَمَّدٍ`.
   - Dual counters: Individual session count + Live worldwide collective count stored in MariaDB.

3. **Free Dhikr Mode with 5 Pre-Loaded Azkar:**
   - Dropdown selection of common Azkar with target limits (33, 100, 500, 1000, or unlimited):
     1. `أَسْتَغْفِرُ اللَّهَ` (*Astaghfirullah*)
     2. `لَا إِلَٰهَ إِلَّا اللَّٰهُ` (*Kalima Tayyiba*)
     3. `حَسْبُنَا اللَّهُ وَنِعْمَ الْوَكِيلُ` (*Hasbunallah*)
     4. `لَا حَوْلَ وَلَا قُوَّةَ إِلَّا بِاللَّٰهِ` (*La Hawla*)
     5. `اللَّهُ لَا إِلَٰهَ إِلَّا هُوَ الْحَيُّ الْقَيُّومُ` (*Ayatul Kursi*)

4. **Spoken Arabic Audio Recitation:**
   - Authentic spoken Arabic recitation played on every tap for all Dhikr options:
     - `/public/audio/subhanallah.mp3`
     - `/public/audio/alhamdulillah.mp3`
     - `/public/audio/allahuakbar.mp3`
     - `/public/audio/durood.mp3`
     - `/public/audio/astaghfirullah.mp3`
     - `/public/audio/kalima.mp3`
     - `/public/audio/hasbunallah.mp3`
     - `/public/audio/lahawla.mp3`
     - `/public/audio/ayatulkursi.mp3`
   - Sound toggle button with persistent mute/unmute preference.

5. **Worldwide Counter State & 0ms Tap Appending:**
   - Initial community counts reset to `0` across MariaDB (`spiritual_counters`), controller defaults, and homepage view.
   - Tap handler updates on-screen counts instantly (0ms latency) while batch synchronization queues server updates asynchronously in the background.

6. **Reciter Name Personalization:**
   - Prominent Reciter Bar on main screen: `👤 Reciter / پڑھنے والا: [ Enter your name ]`.
   - Persisted across reloads in `localStorage.shajjra_reciter_name`.
   - Automatically synchronizes with milestone celebration card.

7. **1080×1080 High-Resolution Milestone Card:**
   - Dynamically generated using HTML5 Canvas with Islamic geometric borders, calligraphy (`مُبَارَكٌ لَكُمْ`), gold medallion, Hadith citations, and timestamp.
   - Prominently displays the reciter's name in a golden ribbon:
     `✦ RECITED BY: [NAME] • عقیدت مند ✦`

8. **Direct WhatsApp Sharing (Bypassing OS Share Sheet):**
   - Desktop and mobile compliant direct sharing via `https://api.whatsapp.com/send?text=...`.
   - 1-click behavior automatically:
     1. Downloads high-res PNG (`shajjra-tasbeeh-[name]-[count]-mubarak.png`).
     2. Copies card image directly to clipboard via `navigator.clipboard.write`.
     3. Opens WhatsApp with rich formatted CTA message and link to `https://shajjra.com/tasbeeh`.

9. **8-Point Technical SEO & Indexing Compliance:**
   - Dedicated keyword targeting (`online tasbeeh counter`, `tasbih fatima`, `durood counter online`).
   - Structured JSON-LD schema (`WebApplication`, `FAQPage`, `BreadcrumbList`).
   - Submitted and verified with IndexNow API (`HTTP 200 OK`).

---

## Option 2: Living Memorials, Isal-e-Sawab & Collective Family Prayer Suite (COMPLETED & LIVE)

### 2.1 Overview & Live Production URLs
- **Main Memorials Directory:** [`https://shajjra.com/memorials`](https://shajjra.com/memorials)
- **Keyword-Rich Pillar Guide:** [`https://shajjra.com/articles/isal-e-sawab-ka-tarika-fatiha-durood-dua-for-deceased`](https://shajjra.com/articles/isal-e-sawab-ka-tarika-fatiha-durood-dua-for-deceased) (with 301 redirect from legacy slug)
- **Top Header Navigation:** Added `🌸 Memorials (یادِ رفتگاں)` with glowing indicator next to Tasbeeh.
- **Sample Ancestor Memorial Profiles:**
  - `https://shajjra.com/users/b36ab413-f3a0-4c5a-9283-ff1016ed7a3e-hazrat-imam-hussain-as`
  - `https://shajjra.com/users/52a3c857-28c1-4836-8ddf-5cd229c699c7-syeda-murtazai-begum`
- **Sitemaps Updated & Live:**
  - `https://shajjra.com/sitemaps/articles.xml` (contains new Isal-e-Sawab guide)
  - `https://shajjra.com/sitemaps/pages.xml` (contains `/memorials`)

### 2.2 Delivered Architecture & Features
1. **Conservative Deceased Eligibility Service (`AncestorMemorialService.php`):**
   - Validates deceased status strictly (`dod`, `yod` <= 2026, historical figures).
   - Assigns culturally respectful Islamic honorifics & prayers (`(a.s)`, `(r.a)`, `(رح)`, `(مرحوم)`).
   - Excludes living profiles automatically.

2. **Living Memorial Suite UI (Matching Green Arched Dome Mockup):**
   - Embedded SVG Islamic mihrab arches with gold star medallion.
   - Dual Urdu/English titles: `ایصالِ ثواب و دعائے مغفرت` / `In Loving Remembrance`.
   - Verified Resting Place linking with Google Maps integration.
   - 4-Tile Live Counters (Durood Sharif, Surah Al-Fatiha, Surah Yaseen, Dua).

3. **Interactive Recitation Modal with Guaranteed Sticky Bottom Footer:**
   - Centered backdrop overlay with fixed header, scrollable Arabic/Urdu/English text.
   - Pinned, always-visible glowing gold completion button:
     `[ ✓ I have completed this recitation • ایصالِ ثواب پیش کریں ]`.
   - Animated visual tile pulse and real-time badge incrementation on dedication.

4. **Robust Persistence Across Page Refreshes (`localStorage` + MariaDB Atomic API):**
   - Implemented `Math.max(localStorage, DOM, serverAPI)` logic preventing any count reset upon refresh.
   - Added personal dedications counter badge (`🤲 Your recitations for this ancestor: X`).
   - Atomic database transactions with idempotency key logging in `ancestor_tribute_logs`.

5. **Viral Family Sharing & 1080x1080 Card Generator:**
   - Dynamic 1-click WhatsApp family prayer invitation generator.
   - In-browser HTML5 Canvas generator exporting high-resolution downloadable memorial cards.

---

## Option 3: Sufi Shajra Sharif Daily Manajat & Silsila Tracker (PENDING / FUTURE)

### 3.1 Concept Overview
A dedicated interactive utility targeting high-volume search queries discovered in competitor keyword audits (`shajra attariya`, `shajra e qadria`, `shajra e razviya`, `shajra chishtiya`). Disciples of major Sufi orders can track their daily morning and evening litanies through the unbroken spiritual golden chain.

### 3.2 Strategic Value
- **High Daily Repeat Visits:** Disciples recite their Shajra Sharif daily (morning/evening), creating a consistent twice-daily user habit.
- **Captures High Search Intent:** Thousands of users actively search for PDF/online versions of their spiritual order's Shajra.
- **Bridge to Genealogy:** Connects spiritual lineage (Tariqah silsila) with biological lineage (Shajra Nasab).

### 3.3 Proposed Features & Mechanics
1. **Interactive Spiritual Chain Navigator:**
   - Step through the 42 spiritual masters from Prophet Muhammad ﷺ and Hazrat Ali (R.A) down to the modern Pir/Sheikh.
   - Each tap highlights the master, displaying:
     - Name & Title (e.g., *Sultan-ul-Awliya Sheikh Abdul Qadir Jilani*)
     - Resting Place / Mazar location
     - Specific poetic Manajat couplet / Fatiha
2. **Order (Silsila) Selector:**
   - Qadiriyya / Razaviyya / Attariyya
   - Chishtiyya
   - Suhrawardiyya
   - Naqshbandiyya
3. **Daily Routine Tracker:**
   - Track morning (Fajr) and evening (Maghrib/Isha) completion.
   - Streak counter (e.g., *"7-day litany streak"*).
4. **Dedicated Article & SEO Landing Pages:**
   - Dedicated URLs: `/shajra-sharif-tracker`, `/silsila-qadria`, `/silsila-chishtia`.

### 3.4 Implementation Checklist for Future Session
- [ ] Compile verified 42-link silsila database records for major spiritual orders.
- [ ] Create interactive timeline/chain UI with tap-to-progress litany flow.
- [ ] Add poetic Urdu/Arabic manajat verses with audio recitation.
- [ ] Set up streak persistence in `localStorage` and optional user account sync.
- [ ] Publish targeting SEO content and submit to IndexNow.

---

## Technical Specifications & Server Architecture

### Production Server
- **Host:** AWS EC2 (`3.111.203.129`)
- **App Directory:** `/root/shajjra-new-clone`
- **Database:** MariaDB `jawad_clone` on `localhost` (`root:Jawad123jawad`)

### Database Table: `spiritual_counters`
```sql
CREATE TABLE `spiritual_counters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `counter_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `counter_value` bigint(20) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `spiritual_counters_counter_key_unique` (`counter_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Current Live Keys:**
- `durood_global` (every Durood tap)
- `tasbih_fatima_cycles` (COMPLETED 100-count cycles only, as of 2026-10-21)
- `tasbih_fatima_taps` (every tap in Fatima mode, added 2026-10-21)
- `dhikr_general` (every Free Dhikr tap)
- `ancestor_{uuid}` (for individual ancestor prayers)

### Deployment Command Quick Reference
```bash
# Sync files to EC2
scp resources/views/tasbeeh/index.blade.php root@3.111.203.129:/root/shajjra-new-clone/resources/views/tasbeeh/
scp app/Http/Controllers/TasbeehController.php root@3.111.203.129:/root/shajjra-new-clone/app/Http/Controllers/

# Clear production view and config cache
ssh root@3.111.203.129 "cd /root/shajjra-new-clone && php artisan view:clear && php artisan cache:clear"
```

---

## Session Log: 2026-10-21 (Live counter, nav CTAs, keyword article)

> Read this first when resuming. Everything below is **deployed to production** (EC2 `3.111.203.129`, `/root/shajjra-new-clone`).

### A. Persistent real-time global counter (DONE, LIVE)
Problems found in the original launch, now fixed:
- Page never re-fetched stats (not real-time). Fixed: polls `/api/tasbeeh/stats` every 5s while tab visible; numbers tween up; own pending taps are added on top so the display never goes backwards.
- Sync key was chosen at sync time (mode switch misattributed taps). Fixed: key is captured at tap time (`pending{}` map per key).
- Fatima counter stored taps, not cycles. Fixed: `tasbih_fatima_taps` = taps, `tasbih_fatima_cycles` = completed cycles. `total_all` = `durood_global + tasbih_fatima_taps + dhikr_general`; `ancestor_*` keys are excluded.
- Taps lost on tab close / >100 batch. Fixed: flush on `visibilitychange` and `pagehide` (fetch `keepalive`), batch limit raised to 1000, failed sends are re-queued.
- Check-then-insert race. Fixed: single atomic `INSERT ... ON DUPLICATE KEY UPDATE` in `TasbeehController::bump()`.
- `increment` now returns the full stats object, so no second request is needed.
- **Caching bug:** the tasbeeh routes were inside the `public.cache` middleware group (1h public cache on stats + cached CSRF token). The 4 tasbeeh/API routes were moved OUT of that group in `routes/web.php`; stats now returns `no-store`.
- `tasbih_fatima_cycles` was reset to 0 on 2026-10-21 (it held old tap counts).
- Verified on prod: stats JSON fresh, CSRF POST OK (422 on bogus key, not 419).
- Backups of pre-change files: `/root/backup_tasbeeh_20261021_130257/` on the server.

### B. Nav call-to-action pills (DONE, LIVE)
`resources/views/layouts/partials/modern-nav.blade.php`: Essays (cream, 📖, مضامین), Tasbeeh (gold, 📿, green LIVE badge, تسبیح) and Certificate (emerald, 📜, سند) are animated pills (`.tasbeeh-cta` + `cta-essay|cta-cert`), driven by `'cta'` keys in `$navItems` and the `$ctaMeta` array. Under 1280px the Arabic labels and LIVE text are hidden and padding shrinks; pill has `flex: 0 0 auto; min-width: max-content` so the label never clips. Mobile menu shows full-width pills. Respects `prefers-reduced-motion`.

### C. Keyword research + new article (DONE, LIVE, IndexNow sent)
- Source keywords (from KeywordsEverywhere-style screenshot): online tasbeeh counter / free / app / for pc / digital / calculator / purchase, free online tasbih counter, tasbih counter on phone / ring, digital tasbeeh counter online pakistan, tasbih tally counter, "online tashbeeh".
- SERP intent split: (1) use-a-counter-now (app stores, browser tools such as MyTasbih and Tasbih Hub); (2) buy a physical ring/clicker (Daraz, Darussalam, OLX); (3) comparison (almost no good pages: the content gap we targeted). No search-volume data was pulled (needs paid credits).
- New article: **https://shajjra.com/articles/free-online-tasbeeh-counter-digital-tasbih-counter-phone-pc-app** (slug `free-online-tasbeeh-counter-digital-tasbih-counter-phone-pc-app`), title "Free Online Tasbeeh Counter for Phone, PC & App (Compared)". About 2,400 words: comparison table (online vs app vs ring vs beads), how-to for phone/PC, Pakistan buy-vs-free section, Tasbih-e-Fatima counting, permissibility (hedged, "ask your scholar"), habit tips, Urdu section, 8 FAQs (FAQPage schema), 2 CTAs to `/tasbeeh`.
- Kept distinct from the older hadith-focused guide `online-tasbeeh-counter-and-tasbih-fatima-guide` (avoid cannibalisation); the two cross-link, and `/tasbeeh` links to the new article.
- SEO audit (title, meta, canonical, robots, H1/H2, Article + FAQPage JSON-LD, OG/Twitter, sitemap lastmod, internal links, IndexNow): all pass after shortening the title from 107 to about 68 chars.
- Note: a trailing comma pasted with the URL gives a 404 (not a bug).

### D. Open items / next steps
- [ ] Request indexing for the new article in Google Search Console (IndexNow covers Bing/Yandex only).
- [ ] Create a custom 1200x630 OG image for the article (currently the default site card); add `image` to Article JSON-LD.
- [ ] Optional: homepage "Tap to begin" nudge, sticky mobile CTA on `/tasbeeh`, show live global count inside the nav pill, SSE/Reverb instead of polling if traffic grows.
- [ ] Optional: make article routes tolerate trailing punctuation (`,` `.`).
- [ ] Have a scholar review the permissibility paragraph in the new article.
- [ ] Option 2 (Isal-e-Sawab) and Option 3 (Silsila Tracker) above are still pending.
- [ ] Verify the nav pills visually at 1024 / 1280 / 1440px+ (only checked from a user screenshot at about 1000px css width).

### E. Gotchas for the next session
- **`/app/`, `/routes/`, `/resources/` are in `.gitignore`**, so none of the PHP/Blade code is version-controlled. The local folder and the EC2 server are the only copies; nothing from this session is committed. Keep them in sync with `scp` and take server backups before overwriting.
- No PHP is installed locally. Lint on the server: `php -l <file>` before clearing caches.
- `ArticleController.php` quote escaping (`\'`) and `updated_at` rules: see `SEO_MASTER_STRATEGY_AND_PROGRESS_TRACKER.md` pre-flight checklist.
- After any deploy: `php artisan route:clear && view:clear && cache:clear` (sitemaps cache 24h).
- Files touched this session: `app/Http/Controllers/TasbeehController.php`, `app/Http/Controllers/ArticleController.php`, `routes/web.php`, `resources/views/tasbeeh/index.blade.php`, `resources/views/layouts/partials/modern-nav.blade.php`.


---

## Upcoming Changes & Next-Session Roadmap (Saved: December 4, 2026)

### Completed in December 4, 2026 Session (Live on Production)
- **Option C (SEO & Tasbeeh Polish):** Custom `1200x630` OG image (`public/images/og-tasbeeh-counter-guide.jpg`), trailing punctuation `301` tolerance in `ArticleController::show()`, live global count pill in `modern-nav.blade.php`, and tap nudge on `/tasbeeh`.
- **Expanded `/tasbeeh` Bilingual Guide:** Added English + Urdu sections for *Tasbeeh Fatima*, *Durood*, *Free Zikr*, *Dhikar*, and *Azkaar*.
- **3 New Long-Form Pillar Articles (2,700–3,560+ words each, 10 FAQs, Urdu guides, Sitemap & IndexNow `200 OK`):**
  1. `https://shajjra.com/articles/nadra-8009-sms-family-tree-cnic-check-pakistan`
  2. `https://shajjra.com/articles/rizvi-syed-caste-history-family-tree-lineage`
  3. `https://shajjra.com/articles/hazrat-imam-hasan-askari-family-tree-and-lineage`

---

### Track 1: Next Major Feature Phase (Ready to Build)
- **Option 3 — Sufi Shajra Sharif Daily Manajat & Silsila Tracker (`/shajra-sharif-tracker`)**
  - **Spiritual Golden Chain Navigator:** Interactive 42-link timeline from the Prophet Muhammad ﷺ and Hazrat Ali (a.s) down to modern Mashaykh (Hazrat Abdul Qadir Jilani, Khwaja Moinuddin Chishti, etc.).
  - **Silsila Order Switcher:** Support for *Qadiriyya / Razaviyya / Attariyya*, *Chishtiyya*, *Suhrawardiyya*, and *Naqshbandiyya*.
  - **Daily Litany & Streak Tracker:** Morning/evening completion tracking with `localStorage` streak counter (similar to Tasbeeh).
  - **Targeted SEO Landing Pages:** `/shajra-sharif-tracker`, `/silsila-qadria`, `/silsila-chishtia` to capture high-volume search intent.

### Track 2: Living Memorials (Pathway 2) — Advanced Enhancements
1. **Barsi / Death Anniversary Discovery:**
   - Automated module on `/memorials` highlighting ancestors whose death anniversaries (`dod` / `yod`) occur in the current month.
   - "Add to Calendar" / WhatsApp family prayer reminder trigger.
2. **Audio Recitation Player in Reader Modal:**
   - Embedded, respectful Arabic audio playback inside `memorial-card.blade.php` for Surah Al-Fatiha and Durood Sharif.
3. **Automated Feature & Regression Test Suite:**
   - Automated PHPUnit tests for `AncestorMemorialService` (deceased eligibility verification, living profile exclusion, idempotency checks, and rate-limiting).

### Track 3: SEO & Google Search Console Monitoring
1. **GSC Indexing Inspection:**
   - Verify GSC processing for `https://shajjra.com/sitemap.xml` and the requested indexing queue (`/articles/isal-e-sawab-ka-tarika-fatiha-durood-dua-for-deceased`, `/memorials`, and the 3 new Dec 4 pillar articles).
2. **Striking Distance Ranking Review (14-Day Baseline):**
   - Review positions 4–10 in GSC for `shajra nasab`, `naqvi caste`, `shajra attaria`, `rizvi caste`, `nadra 8009`, and `isal e sawab`.

### Track 4: Repository Hygiene
- **Merge Feature Branch to `main`:**
  - Currently on `phase-4-pathway-2-living-memorials`. Merge cleanly into local `main` before starting the next major phase.
