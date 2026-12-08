# BEYOND (beyond-expo.gr) — Handoff για Claude Code
Ημερομηνία: 1/12/2026 · Πηγή: Claude project «BEYOND website»

Βάλε αυτό το αρχείο στο repo (π.χ. `docs/beyond-handoff.md`) και ανέφερέ το από το `CLAUDE.md`, ώστε κάθε session του Claude Code να ξεκινά με όλο το ιστορικό.

---

## 1. Το έργο
- **Πελάτης:** BEYOND (έκθεση). Site: beyond-expo.gr.
- **Τι κάνουμε:** redesign και μεταφορά του site στους δικούς μας servers (Plesk).
- **Πλατφόρμα:** WordPress, **custom theme από το μηδέν** (όχι child theme, όχι Gutenberg).
- **Περιεχόμενο:** νέα κείμενα. Πολλά media μεταφέρονται από το υπάρχον site.
- **Γλώσσες:** EN έτοιμα στο Figma. Τα ελληνικά εκκρεμούν (τα ελέγχει ο Jack).

## 2. Πού βρίσκεται το design
- **Figma file key:** `bC2o6eJuE1L3iHozaytmXz`
- **Σελίδα:** «Design proposal 02» (node `61:1019`)
- Desktop frames πλάτους 1920 στο y 0. Mobile frames πλάτους 390 στο y 6400, ακριβώς κάτω από το αντίστοιχο desktop (ίδιο x).
- Ονόματα frames: `Beyond-<Σελίδα> · Desktop · EN` και `Beyond-<Σελίδα> · Mobile · EN`.

### Χάρτης σελίδων (σειρά μενού)
| # | Σελίδα | Desktop node | Mobile node |
|---|---|---|---|
| 1 | Home | 61:1024 | 234:2 |
| 2 | Menu Open | 184:220 | 234:267 |
| 3 | About | 179:2 | 231:2 |
| 4 | Solution Providers | 69:25 | 232:124 |
| 5 | Hosted Buyers | 71:25 | 233:2 |
| 6 | Exhibitor Solutions Catalogue | 71:158 | 233:121 |
| 7 | Visit | 71:279 | 233:230 |
| 8 | Programme | 180:2 | 232:2 |
| 9 | Partner (Sponsors – Partners) | 202:623 | 235:2 |
| 10 | Exhibitors' Catalogue | 206:786 | 236:2 |
| 11 | Press Kit | 215:1169 | 235:169 |
| 12 | Archive | 215:1399 | 237:2 |
| 13 | Press Releases | 215:1660 | 237:108 |
| 14 | Newsletters | 215:1783 | 237:217 |
| 15 | Photo Gallery | 215:1906 | 237:314 |

Link για Figma MCP: `https://www.figma.com/design/bC2o6eJuE1L3iHozaytmXz/?node-id=61-1024` (άλλαξε το node-id, με `-` αντί για `:`).

## 3. Σημαντικό για την υλοποίηση από Figma
- **Τα frames είναι flat:** χωρίς container, χωρίς nested auto-layout. Το design δεν έχει «προετοιμαστεί για dev». Άρα το `get_design_context` θα δώσει απόλυτες θέσεις. Η δομή (container, grid, components) χτίζεται στον κώδικα, όχι αντιγράφεται από το Figma.
- **Πηγή κειμένων:** τα desktop frames. Τα mobile έχουν τα ίδια κείμενα (ελέγχθηκε 30/11).
- **Σελίδες-λίστες** (Exhibitors' Catalogue, Press Releases, Newsletters, Archive, Photo Gallery): στο design φαίνονται μόνο οι 5 πρώτες εγγραφές. Στο WP είναι CPT / loops με pagination ή «load more».
- **Tabs χρονολογίας** (Archive, Press Releases, Newsletters, Photo Gallery): φθίνουσα σειρά από το 2026. Στο WP πρέπει να βγαίνουν δυναμικά από τα έτη που έχουν περιεχόμενο.

### Mobile κανόνες (από το design)
- Πλάτος 390, padding 20, περιεχόμενο 350, απόσταση ενοτήτων 64.
- Header: μόνο logo + burger (χωρίς countdown, που υπάρχει στο desktop).
- Home: το CONVERT μένει πάνω στην εικόνα. Άλλες σελίδες: η εικόνα KV γίνεται λωρίδα πάνω από το κείμενο.
- Κάρτες στοιβαγμένες στα 350, panels full-bleed, tiles 2 ανά σειρά (industries 3).
- Tabs χρονολογίας: pills ύψους 40, ίδια χρώματα με desktop. Έως 5 tabs γεμίζουν το πλάτος. Με 6+ οριζόντιο scroll, pills 60 px, το τελευταίο μισοκομμένο στην άκρη.
- Χωρίς hover και χωρίς QR. Στη θέση των QR μπαίνουν store badges.
- Footer: φόρμα στοιβαγμένη, co-organisers σε 2 σειρές.
- Glows: layers «Glow · left» / «Glow · right» πίσω από το περιεχόμενο (όχι στο Menu). Στον κώδικα: decorative background (pseudo-elements ή absolutely positioned, `pointer-events:none`, `aria-hidden`).

## 4. Τεχνικές συμβάσεις agency
- Custom WordPress theme, page templates με **ACF fields** (WYSIWYG για κείμενα που γράφει ο admin). Όχι Gutenberg blocks.
- SCSS design system agency: fluid typography με `clamp()`, 8px grid. (Τα χρώματα του BEYOND παίρνονται από το Figma με `get_variable_defs`, όχι τα default της agency.)
- Asset versioning στο enqueue με `filemtime()` (standard στο boilerplate).
- Το boilerplate repo έχει markdown οδηγούς για development από Figma μέσω Figma MCP. Ακολουθούνται αυτοί.

## 5. Workflow (αποφασίστηκε Νοέμβριο 2026)
- Δουλειά σε **Claude Code cloud sessions**, συνήθως μόνο στο `main`.
- Νέο έργο: GitHub template repo (boilerplate) → σύνδεση στο Claude Code → deploy σε Plesk staging μέσω **Plesk Git webhook**.
- Οι developers συνεννοούνται πριν πειράξουν το staging. Μπορεί να χρησιμοποιείται και SFTP από VS Code παράλληλα.
- Το live deploy γίνεται χειροκίνητα.
- Το `CLAUDE.md` το γράφει ο Διονύσης.

## 6. Κατάσταση design (1/12/2026)
- **Nod desktop:** project 298 «Web Design». V1 (26/11) και V2 (27/11, 8 σελίδες) στάλθηκαν στον πελάτη. **V3** (και οι 15 σελίδες) είναι σε εσωτερικό review με Χρόνη και Ξενάκη. **Δεν έχει σταλεί στον πελάτη.**
- **Nod mobile:** project 301 «Web Design · Mobile», V1 με τις 15 σελίδες, εσωτερικό review. Δεν έχει σταλεί.
- Επόμενα βήματα design: διορθώσεις στα ίδια frames → refresh στο Nod → αποστολή στον πελάτη → έγκριση → προετοιμασία για dev.

## 7. Ανοιχτά θέματα που επηρεάζουν το development
- **Το design δεν είναι εγκεκριμένο.** Ό,τι χτιστεί τώρα μπορεί να αλλάξει. Ασφαλή να ξεκινήσουν: στήσιμο theme από boilerplate, tokens (χρώματα/typography), header/footer/menu, CPTs και ACF δομή.
- **Partner mobile** (4.564 px ύψος): grid ή carousel ανά κατηγορία; Ανοιχτό.
- **Φίλτρα Exhibitors' Catalogue στο mobile:** ανοιχτά ή κλειστά (accordion ή bottom sheet); Ανοιχτό.
- **Archive:** layers «02 Video · …» χωρίς πραγματικό video. Να διευκρινιστεί αν θα υπάρχει video ή είναι στατικό.
- **Ελληνικά κείμενα:** εκκρεμούν (Jack). Να προβλεφθεί πολυγλωσσία από την αρχή (string translation στο theme, π.χ. WPML/Polylang, απόφαση ανοιχτή).
- **Migration media** από το τρέχον beyond-expo.gr: δεν έχει οριστεί τρόπος.

## 7b. Αποφάσεις development (1/12/2026, Διονύσης)
- **Εύρος:** υλοποιούνται μόνο οι σελίδες 1–8 του χάρτη (Home έως και **Programme**). Οι 9–15 (Partner, Exhibitors' Catalogue, Press Kit, Archive, Press Releases, Newsletters, Photo Gallery) **δεν** γίνονται τώρα.
- **Δυναμικό περιεχόμενο:** μόνο σελίδες με ACF. Χωρίς custom post types και χωρίς taxonomies.
- **Hero:** η εικόνα του hero σε κάθε σελίδα είναι πάντα το **featured image** της σελίδας (`get_the_post_thumbnail()`), ακόμα κι αν στο Figma δεν έχει tag `[wp:featured_image]`. Δεν φτιάχνεται ACF πεδίο για αυτήν. Αν στο Figma φαίνεται η ίδια εικόνα παντού, δεν πειράζει: οι εικόνες μπαίνουν χειροκίνητα αργότερα. Το θέμα δηλώνει `add_theme_support('post-thumbnails')` ώστε να φαίνεται το πλαίσιο «Featured image» στο wp-admin. Η αρχική χρησιμοποιεί κι αυτή το featured image, με το κάδρο του Figma (βλ. `.hero-home` στο `_home.scss`).
- **Figma χωρίς κανόνες ονομασίας:** το design δεν ακολουθεί το `figma-naming-guide.md`. Αν το ACF βγαίνει μπερδεμένο, σταματάμε και ενημερώνουμε τον Διονύση με το τι πρέπει να ομαδοποιηθεί/μετονομαστεί στο Figma (βλ. «FIGMA QUALITY CHECK» στο `stage-1-acf.md`).
- **Staging:** https://beyond.conceptmaniax.gr (wp-admin: `/wp-admin/`). Η σύνδεση γίνεται από τον χρήστη στον browser της εφαρμογής και μένει αποθηκευμένη.
- **Figma MCP:** χρησιμοποιείται η σύνδεση του λογαριασμού Concept Maniax. Ο λογαριασμός Straktor Media δεν έχει πρόσβαση στο αρχείο.

## 8. Προτεινόμενο πρώτο prompt στο Claude Code
> Διάβασε το `docs/beyond-handoff.md` και τους Figma οδηγούς του boilerplate. Με το Figma MCP πάρε τα variables/styles από το file `bC2o6eJuE1L3iHozaytmXz` και στήσε τα design tokens σε SCSS. Μετά υλοποίησε header, menu (node 184:220) και footer από το Home (61:1024) και το mobile Home (234:2). Μην αντιγράφεις απόλυτες θέσεις: τα frames είναι flat, φτιάξε σωστό container και grid.

## 7c. Tracking, SEO, plugins (staging, Δεκ 2026)
- **GTM:** `GTM-WCDTW4CX` (ίδιο με το παλιό site) μέσω plugin *GTM4WP*, placement «αυτόματα μετά το `<body>`» (`wp_body_open()` στο header.php).
- **Meta Pixel `659873933230271`:** φορτώνει μέσα από το GTM container (επιβεβαιωμένο: το `fbevents.js` φορτώνει στο staging χωρίς κώδικα στο θέμα). Δεν μπαίνει δεύτερη φορά σε κώδικα/plugin, για να μη μετράει διπλά.
- **Site Kit:** εγκατεστημένο, όχι συνδεδεμένο (θα συνδεθεί με το conceptmaniax@gmail.com όταν δοθεί access). Αν το GA4 (`G-3DTY2F08CP`) υπάρχει ήδη στο GTM, στο Site Kit να μη μπει το snippet του GA (διπλή μέτρηση).
- **Rank Math:** χωρίς λογαριασμό (Skip), το setup wizard δεν έχει γίνει (site type, sitemaps κ.λπ. — να γίνει πριν το launch). Module **Redirections** ενεργό:
  - 301: `/about-the-exhibition/` → `/about/` · `/exhibitors/exhibitors-documents/` → `/solution-providers/` · `/european-ai-solutions-catalogue/` → `/exhibitor-solutions-catalogue/` · `/access/` → `/visit/` · `/about-cookies/` → `/cookie-policy/` · `/agenda/` → `/programme/` (το παλιό μενού δεν είχε Programme· το `/agenda/` ήταν η πιο κοντινή σελίδα). `/` και `/hosted-buyers/` ίδια URL.
  - **Fallback Behavior = Redirect to Homepage**: κάθε άλλο URL που δεν υπάρχει πάει στην αρχική (άρα το 404.php δεν εμφανίζεται πια).
  - ⚠️ Τα destinations αποθηκεύτηκαν ως πλήρη URLs `https://beyond.conceptmaniax.gr/...` → στο launch χρειάζεται search & replace του domain και στον πίνακα `wp_rank_math_redirections` (τα περισσότερα migration tools το κάνουν σε όλους τους πίνακες).
- **Newsletter (παλιό site, ελέγχθηκε 04/12/2026):** Elementor Pro form μόνο με email. EN: footer template #6948 «Footer Subscribers EN» · GR: footer template #11668 «Footer 2023 EL», form «New Form». Ενέργειες: αποθήκευση στο Elementor → Submissions + ένα email ειδοποίησης (στη διεύθυνση expo@ του domain be4ond-expo.gr). Δεύτερο email είναι ρυθμισμένο αλλά ανενεργό. Καμία σύνδεση με Tellody/Mailchimp ή άλλο newsletter service. Εγγραφές footer: ~679 EN (από 05/2023) + ~627 GR (από 02/2024), χωρίς αφαίρεση διπλών. **Νέο site:** Ninja Forms «Newsletter (EN)» id 6 / «Newsletter (GR)» id 7, επιλογή από Global → «Newsletter form» (πεδίο κειμένου, τιμή ανά γλώσσα). Αποθήκευση στο Ninja Forms → Submissions + email ειδοποίησης στην ίδια διεύθυνση με το παλιό site. Οι παλιές εγγραφές δεν έχουν μεταφερθεί· εξάγονται σε CSV από το Elementor → Submissions του παλιού site.
- **Cookie consent (Complianz, free 7.5.9):** ενεργό. Ρυθμίσεις όπως στο παλιό (EU/GDPR, opt-in, Accept / Deny / View preferences, κάτω δεξιά) με χρώματα BEYOND (navy #0f0d3a, κίτρινο Accept, violet toggles). Statistics = «Google Tag Manager fires this script», marketing = ναι (Meta Pixel), cookie document = η σελίδα Cookie Policy. Χωρίς Website Scan / cookiedatabase.org (θέλουν λογαριασμό Complianz).
  - Τα χρώματα/κείμενα του banner αποθηκεύονται στο banner record (endpoint `do_action/update_banner_data`), όχι στα γενικά fields — αλλάζουν από Consent Banner → Colors/Texts.
  - **GTM (GTM-WCDTW4CX, λογαριασμός «Helexpo Analytics», access με conceptmaniax@gmail.com):** έτοιμο στο workspace **«BEYOND new site - Complianz consent (publish at launch)»**, ΧΩΡΙΣ publish. Triggers «Complianz - Statistics consent» (`cmplz_event_statistics`) → tag «Beyond Tag - G-3DTY2F08CP»· «Complianz - Marketing consent» (`cmplz_event_marketing`) → tag «Facebook Pixel». Δοκιμασμένο σε Preview στο staging (πριν consent: τίποτα· Accept: GA4 + Pixel· επόμενη σελίδα: ξανά· Deny: τίποτα).
  - ⚠️ **ΣΤΟ LAUNCH: Submit/Publish αυτό το workspace.** Όχι νωρίτερα: το παλιό live site δεν στέλνει `cmplz_event_*` (το Complianz του φορτώνει το GA μόνο του), άρα θα σταματούσαν GA + Pixel στο live.
- **Σελίδες:** Cookie Policy (`/cookie-policy/`, κείμενο από το παλιό `/about-cookies/`, template `page.php`), 404 (`404.php`, χωρίς Figma).
- **Privacy Policy:** EN `/privacy-policy/` (ID 3) + GR μετάφραση WPML `/el/privacy-policy/` (ID 300), κείμενο από τα PDF της HELEXPO (Έκδοση 2, 01/03/2026) χωρίς εξώφυλλο/περιεχόμενα. Δηλωμένη στο Complianz ως Privacy Statement (link στο banner).
- **Solution Providers:** τα 2 «Download the exhibitor kit» → `BEYOND-2027-InfoKit-EN.pdf` (Media ID 298). Τα 4 PDF της ενότητας Documents εκκρεμούν. Σε κουμπιά CTA, link σε .pdf κατεβάζει το αρχείο (`download`).

## 7d. Hero αρχικής = video (Δεκ 2026)
- ACF «Hero | Home» (`hero__home`): video_type (Vimeo/YouTube), vimeo (ID ή ID/hash), youtube (link ή ID), video_fallback_image (poster· αλλιώς featured image).
- Τρέχον βίντεο: Vimeo `1252007685` (1920×1080). Vimeo: Embed only, embed μόνο σε `beyond.conceptmaniax.gr` + `beyond-expo.gr` (καλύπτει και www).
- `src/js/logic/heroVideo.js` (@vimeo/player): autoplay muted (οι browsers δεν επιτρέπουν autoplay με ήχο), loop, controls=0, `dnt=1` (χωρίς cookies → παίζει πριν το Complianz), υψηλότερη διαθέσιμη ποιότητα, pause όταν βγαίνει από την οθόνη, χωρίς autoplay σε prefers-reduced-motion. Δικά μας κουμπιά play/pause + ήχος κάτω αριστερά.
- Τα γραφικά KV (CONVERT…, ημερομηνία, Organised by) αφαιρέθηκαν από το hero — υπάρχουν μέσα στο ίδιο το βίντεο.

## 7e. Ελληνικά (WPML) & νέα κείμενα (03/12/2026)
- Πηγή κειμένων: `BEYOND_2027_Nea_Keimena_Site.docx` + `Nea_keimena_Beyond_about_programm_1.docx` (ο πελάτης). Αγγλικά = προεπιλογή, ελληνικά = μετάφραση WPML στο `/el/`.
- EN αλλαγές από το docx: Home τίτλος με κόμμα, «European solution providers», «Defence & Dual-Use»· Solution Providers +«Strategic positioning…», «European AI Solutions Catalogue»· Hosted Buyers «health and defence», «Apply as a hosted buyer»· Catalogue κείμενο/κουμπί «Get listed», **τίτλος σελίδας → «European AI Solutions Catalogue»** (slug ίδιο). Ορθογραφία EN ενιαία σε British (organised, specialised, personalised…). Global: emails footer διορθώθηκαν (Solution Providers: beyond@helexpo.gr, Partnerships: info@be-best.gr), newsletter «…every two weeks.»
- **07/12/2026 — Figma «Presentation V4» υπερισχύει του docx** (απόφαση χρήστη): Home «The power of AI driving your business.», χωρίς «European», «Dual Use Technology» (GR «Τεχνολογία Διπλής Χρήσης»), +μετρητής «100+ Hosted Buyers»· About «A.I. solutions»· Solution Providers 4 πλεονεκτήματα (έφυγε το «Strategic positioning»)· Hosted Buyers «Apply as hosted buyer», «…infrastructure, and health,…»· Catalogue: τίτλος «Exhibitor Solutions Catalogue» (GR «Κατάλογος Λύσεων Εκθετών»), κουμπιά «Book your booth & Get listed» → Contact· Contact: As an Exhibitor / As a Sponsor / For Content, Conference & Startup Village, «Metropolitan Exhibition Centre» (Τ.Κ. 190 19 κρατήθηκε· το Figma έχει τυπογραφικό 109 19)· Footer: «Solution Providers - Sponsorships: info@be-best.gr», «Partnerships: beyond@helexpo.gr». Ορθογραφία EN πλέον αμερικάνικη όπου την αλλάζει το Figma (specialized, organizations, organized, personalized, customized)· το «Organised by» μένει όπως στο Figma.
- **07/12/2026 — Visit «Practical info»** (Figma V4): Ωράριο, Shuttle (GR «Δωρεάν Shuttle Bus»), 3η κάρτα = χάρτης πρόσβασης (media 420, GR 421) που ανοίγει σε lightbox (νέο υπο-πεδίο `photo` στο repeater, `<dialog>` + `src/js/pages/visit.js`). Χάρτης Google: πεδίο «Map embed URL» = `maps.google.com/maps?ll=37.953441,23.958523&z=18&…&cid=7454826707735531593&output=embed` (hl=en / hl=el). Ο μετρητής «100+ Hosted Buyers» αφαιρέθηκε ξανά από την Αρχική (απόφαση χρήστη).
- **07/12/2026 — Visit «Access»** (UI από snfcc.org/your-visit/information): ACF `access__visit` (heading + repeater item/icon/text). Desktop ≥1025: tabs αριστερά, περιεχόμενο δεξιά· ≤1024: accordion (ίδιο markup, `src/js/logic/accessTabs.js`). Εικονίδια inline SVG στο `visit.php` (airport/car/metro/railway/bus/coach). Figma: «05 Section · Access» στο Visit V4 + mobile mock & component «Access tab» κάτω από το frame.
- GR σελίδες (IDs): Αρχική 303, Σχετικά 305, Πάροχοι Λύσεων 307, Hosted Buyers 309, Κατάλογος 319, Επίσκεψη 321, Πρόγραμμα 323, Πολιτική Απορρήτου 300, Πολιτική Cookies 332 (κείμενο από το παλιό /el/about-cookies/). Ίδια slugs με τα EN. Μενού: WPML Menus sync. Global (ACF options) έχει ξεχωριστές τιμές ανά γλώσσα — συμπληρωμένες.
- Theme strings (_e/__ 'boilerplate'): `languages/el.po` + `el.mo` (`load_theme_textdomain`). Νέα string → πρόσθεσέ το και ξαναφτιάξε το .mo.
- Δεν μπήκαν (δεν υπάρχουν πεδία/design ή είναι σε [ ] = «όταν επιβεβαιωθούν»): 4η κάρτα Home «Showcase your product / Get listed», πακέτο Solution Provider [€5,000] / shared showcase / founding rate [date], Visit Business & Group Pass [price] + «You don't pay to get in…», κουμπιά «Get your Business Pass · Bring your team» στο Visit.
- Redirect: παλιό Startup Village (`/beyond-startup-village-2026-be-part-of-innovation/`, `/startup-application-form-beyond-startup-village/`) → `/solution-providers/`.
- Complianz banner στα ελληνικά: μεταφρασμένο (WPML String Translation, domain «complianz»). Η ελληνική «Πολιτική Cookies» (332) συνδέθηκε ως μετάφραση της αγγλικής (291).
- PDF Documents (EN/GR) + ελληνικό InfoKit ανέβηκαν στο Media Library (IDs 334–338) και συνδέθηκαν.

## 7f. Contact, favicon, sponsor, QR εφαρμογής (04/12/2026)
- **Ανέβασμα στον server:** όχι μέσω git. Το Virgo Auto-FTP στο Cursor (φάκελος beyond ανοιχτός) ανεβάζει κάθε αλλαγή αρχείου. Αν κάτι δεν φαίνεται στο staging, έλεγξε ότι το Virgo είναι ενεργό.
- **Contact** (`contact.php`, ACF «Contact» → `hero__contact`, `contact__contact`): EN σελίδα 362 `/contact/` (τίτλος «Contact us»), GR 363 `/el/contact/` («Επικοινωνία»). Featured image = ίδια με Visit (media 248).
- **Φόρμα = Ninja Forms**: EN «Contact (EN)» id **4**, GR «Contact (GR)» id **5** (το πεδίο `form` της σελίδας κρατά το ID). Ενέργειες: αποθήκευση υποβολής (Ninja Forms → Submissions), email ειδοποίησης σε beyond@helexpo.gr (reply-to = email του αποστολέα), μήνυμα επιτυχίας. Στυλ στο `_contact.scss`, placeholder χώρας στο `src/js/pages/contact.js`.
- Όλα τα «Register free / Register for free / Δωρεάν εγγραφή» (Home, About, Visit, Programme) → Contact της ίδιας γλώσσας.
- **Favicon**: «O» του λογοτύπου (`assets/img/favicon.svg`, `favicon-32.png`, `apple-touch-icon.png`, `inc/branding.php`). Αν οριστεί Site Icon στο Settings → General, υπερισχύει. Login: λογότυπο BEYOND σε μπλε φόντο.
- **Platinum sponsor**: Global → «Platinum sponsor» (τίτλος, λογότυπο, link προαιρετικό). Εμφανίζεται πάνω από το footer σε όλες τις σελίδες μόλις μπει λογότυπο.
- **App**: iOS «BEYOND AI EXPO» https://apps.apple.com/app/beyond-ai-expo/id6761518591 · Android «Beyond» (Eventora) https://play.google.com/store/apps/details?id=com.eventora.Beyond. QR στο theme (`assets/img/qr-app-store.svg`, `qr-google-play.svg`), κάθε QR πάνω από το badge του store (Figma Home V4 ενημερώθηκε). Αν μπει εικόνα στα ACF image/image_2 της αρχικής, υπερισχύει. Στο κινητό τα QR κρύβονται, μένουν τα badges.

## 7g. Hero images εσωτερικών σελίδων (04/12/2026)
- Νέα hero από Figma «Presentation V4» (+ Contact), με το crop του design, WebP 2560 px (media 387–392): About 387, Solution Providers & Programme 388, Hosted Buyers 389, Catalogue 390, Visit 391, Contact 392.
- Μέγιστο μέγεθος upload: 2560 px (`big_image_size_threshold` στο functions.php).
- `inc/wpml-sync.php`: όταν αλλάζει το featured image στην αγγλική σελίδα, περνάει αυτόματα σε όλες τις μεταφράσεις.
- Οι αρχικές εικόνες στο Figma για SP/HB/Catalogue/Visit/Contact είναι 1708×1050 → σε 2K/4K είναι λίγο πιο «μαλακές». Για απόλυτη ευκρίνεια χρειάζονται πηγές ≥2560 px από τον designer. Το About είναι σε υψηλή ανάλυση (4096 px).
- Οι πρώτες εικόνες 3840 px (media 381–386) διαγράφηκαν. Μένει ο φάκελος `.tmp-heroes/` στον server (προσωρινός, δεν διαγράφεται αυτόματα από το FTP).
- 05/12/2026: νέες εικόνες από τους designers (5694×3500, Media Library 399–404) κόπηκαν με το crop του Figma → WebP 2560 px: About 405, Solution Providers & Programme 406, Hosted Buyers 407, Catalogue 408, Visit 409, Contact 410 (το «about.jpg» χωρίς γραφικό πήγε στη Contact, το «AI.jpg» στο About, όπως στο Figma). Οι 387–392 διαγράφηκαν.
- ⚠️ Ο server κλείνει προσωρινά τις θύρες 80/443 για την IP του γραφείου μετά από σειρά ανεβασμάτων (ανοίγει ξανά μόνος του σε λίγα λεπτά). Δεν εμφανίζεται στο Fail2Ban του Plesk — μάλλον firewall/ModSecurity του hosting.
- 07/12/2026: νέες εικόνες στο Figma (4096×2518) → WebP 2560 px με το crop του Figma (v3): About & Programme 411 (το Programme παίρνει πλέον την εικόνα του About, όπως στο Figma), Solution Providers 412, Hosted Buyers 413, Catalogue 414, Visit 415, Contact 416. Οι 405–410 (v2) διαγράφηκαν.

## 7h. Launch στο beyond-expo.gr (08/12/2026)
- **Deploy:** το Virgo (`.virgo-ftp.json`) ανεβάζει πλέον στο **live** (beyond-expo.gr), όχι στο staging. Στο `ignore` μπήκαν τα `.md`, `assets/data/**`, `src/sass/**`, `src/js/**`, configs και το ίδιο το `.virgo-ftp.json`.
- **`.htaccess` στο θέμα:** μπλοκάρει από το web τα `.md/.json/.map/.lock/.scss` και τους φακέλους `assets/data`, `acf-json`, `src/sass`, `src/js`, `node_modules`. (Το PHP/ACF τα διαβάζει κανονικά.)
- **Ninja Forms:** όλα τα email ειδοποίησης (Contact EN/GR 4/5, Newsletter EN/GR 6/7) στέλνονται From `contact@beyond-expo.gr`, όνομα «BEYOND», reply-to = email του χρήστη.
- **Rank Math:** 14 νέα 301 από παλιά URLs (Wayback) + τα 7 αρχικά. Knowledge Graph = Organization «BEYOND» με social profiles. Sitemap χωρίς posts/categories/authors, author archives off. Τίτλος & meta description σε όλες τις σελίδες EN/GR (Home με δικό του τίτλο). Site title = «BEYOND».
- **WPML:** ενεργό το hreflang στο head (URLs and SEO → SEO Options).
- **Καθαρισμός:** «Sample Page» και «Hello world» → πρόχειρα (κάνουν 301 στην αρχική).
- **WP Rocket (08/12, μετά το θέμα Lenis):** Delay JS και lazyload (εικόνες/iframes/YouTube) **off** — μένει το native lazy loading του WordPress. Ενεργά: minify CSS/JS, defer JS, Remove Unused CSS, preload, fonts locally. Ο sticky header έγινε rAF-throttled (ένα tween ανά αλλαγή κατεύθυνσης).
- **WP Rocket (αρχικά):** minify CSS/JS, defer JS, delay JS (εξαιρούνται: θέμα `dist/`, Vimeo, Complianz, jQuery/Backbone/Ninja Forms), Remove Unused CSS με safelist (`.is-*`, BEM `--`/`__`, `.nf-*`, `.cmplz-*`, lightbox, lang switcher), lazyload εικόνων/iframes/YouTube (εκτός Vimeo, logo, hero), image dimensions, Google Fonts τοπικά + preload, preload cache, εβδομαδιαίο DB cleanup (spam, auto drafts, optimize tables — όχι revisions). Δοκιμασμένα: video hero, cookie banner, Access tabs, lightbox, φόρμες.
- **Lenis + WP Rocket:** στο safelist του Remove Unused CSS μπήκαν `.lenis(.*)`, `html.lenis(.*)`, `(.*)data-lenis(.*)`. Στο `_libraries.scss` μπήκε το επίσημο CSS του Lenis, μαζί με `.lenis.lenis-smooth iframe{pointer-events:none}`, ώστε ο χάρτης και το Vimeo να μη «σταματούν» το scroll. Μετά από αλλαγή CSS: WP Rocket → Clear Used CSS.
- **Site Kit:** GA4 snippet **off** (το GA4 G-3DTY2F08CP φορτώνει μόνο από το GTM). Search Console/PageSpeed ενεργά.
- GTM workspace «BEYOND new site - Complianz consent» δημοσιεύτηκε 08/12: με Deny ή πριν από επιλογή φορτώνει μόνο το gtm.js (χωρίς GA4/Pixel).
