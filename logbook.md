# SIWES Internship Logbook - BGT Technical Website Project

**Intern:** Software Engineering Intern  
**Company:** BGT (Bendy-Paul Grace Technologies)  
**Period:** April 1, 2026 – September 30, 2026

---

## Weekly Tasks & Milestones Summary

| Week | Date Range | Primary Focus | Key Milestone |
| :--- | :--- | :--- | :--- |
| 1 | Apr 1 - Apr 5 | Orientation & Environment Setup | Successfully configured dev stack & environment. |
| 2 | Apr 6 - Apr 12 | Requirement Analysis & UX Mapping | Finalized sitemap and user flow diagrams. |
| 3 | Apr 13 - Apr 19 | System Architecture & Design System | Defined brand-consistent design tokens (Colors/Typography). |
| 4 | Apr 20 - Apr 26 | Frontend Boilerplate & Asset Prep | Completed base HTML/CSS structure and asset pipeline. |
| 5 | Apr 27 - May 3 | Repository Init & Prototype V1 | Initialized Git repo and deployed first working prototype. |
| 6 | May 4 - May 10 | Asset Optimization & Plugin Integration | Integrated RD Mailform and optimized image storage. |
| 7 | May 11 - May 17 | Phase 1: Landing Page & Core Navigation | Completed Phase 1 updates for the main landing page. |
| 8 | May 18 - May 24 | Mobile UI, Footer & Event Pages | Refined footer, menu drawer, and added NIPITECS pages. |
| 9 | May 25 - May 31 | Phase 3: Dark Mode & Mobile Fixes | Deployed Dark Mode, resolved mobile dropdown bugs. |
| 10 | Jun 1 - Jun 3 | Framework Migration: Django to Laravel | Migrated all templates to Blade, set up routes & auth. |
| 11 | Jun 4 - Jun 10 | Admin Panel & Full CRUD Suite | AdminLTE dashboard, 23 migrations, full admin CRUD system. |
| 12 | Jun 11 - Jun 16 | Post-CRUD Polish & Documentation | End-to-end testing, accessibility audit, README/schema docs. |

---

## Daily Log

### Week 1: Orientation & Setup (April 1 - April 5)
- **Mon, Apr 1:** Attended the SIWES orientation session with the technical lead. We discussed the project goals for the PLAN (Pipeline Professionals' Association of Nigeria) website and the expectations for my role as a software engineering intern.
- **Tue, Apr 2:** Focused on setting up the local development environment. This involved installing VS Code, Git, and configuring a local PHP/Static server to mirror the production environment.
- **Wed, Apr 3:** Conducted a comprehensive review of the existing project documentation and the "note.txt" file containing the official brand colors. I began mapping out how these colors would be applied across the UI.
- **Thu, Apr 4:** Performed a deep dive into the legacy codebase and similar industry-standard association websites. I took notes on common features like member directories and event calendars.
- **Fri, Apr 5:** **Weekly Milestone:** Participated in the first sprint planning meeting. We finalized the development roadmap for the next 8 weeks, prioritizing a "mobile-first" approach.

### Week 2: Design & Analysis (April 6 - April 12)
- **Mon, Apr 8:** Drafted a detailed requirement specification document. I identified key stakeholders (Individual members vs. Corporate sponsors) and their unique user journeys on the site.
- **Tue, Apr 9:** Created the initial sitemap and information architecture. I mapped out the relationship between the main landing page, the blog, and the membership portal.
- **Wed, Apr 10:** Researched modern UI components such as hero sliders and responsive grids. I looked for lightweight libraries to ensure the site remains fast and accessible.
- **Thu, Apr 11:** Designed high-fidelity wireframes for the landing page. I focused on the "become a member" call-to-action sections to ensure they are prominent and clear.
- **Fri, Apr 12:** **Weekly Milestone:** Presented wireframes to the design team. We successfully validated the navigation flow and received approval to proceed to the frontend implementation phase.

### Week 3: Planning & Design System (April 13 - April 19)
- **Mon, Apr 15:** Structured the project directory according to industry best practices, separating `static` assets (css, js, images) from the `templates` folder.
- **Tue, Apr 16:** Developed a CSS design system based on the PLAN brand colors: Green (#098f4a), Blue (#21144a), and Red (#ad342c). I created a `variables.css` file to manage these globally.
- **Wed, Apr 17:** Curated and optimized initial image assets for the homepage slider. I used batch processing to ensure all images followed a consistent aspect ratio and file size.
- **Thu, Apr 18:** Set up the HTML5 boilerplate and integrated Bootstrap 5 for its robust responsive grid system. I verified the initial layout on multiple screen sizes.
- **Fri, Apr 19:** **Weekly Milestone:** Completed the Design System documentation. This ensures that any future additions to the site will maintain visual consistency with the initial prototype.

### Week 4: Implementation Phase (April 20 - April 26)
- **Mon, Apr 22:** Began coding the main navigation bar. I used the RD Navbar plugin for its powerful dropdown and sticky header capabilities.
- **Tue, Apr 23:** Integrated core JavaScript libraries including JQuery and Slick Slider. I ensured that all scripts were properly minified and loaded asynchronously where possible.
- **Wed, Apr 24:** Built the "Some of Our Members" and "Industry Sponsors" sections. I focused on clean alignment and spacing to give the organization a professional appearance.
- **Thu, Apr 25:** Developed the placeholder cards for the "Events" section. I implemented a hover effect to improve user engagement on desktop views.
- **Fri, Apr 26:** **Weekly Milestone:** Successfully built the first fully responsive homepage layout. I performed a "smoke test" on navigation links to ensure there were no broken paths.

### Week 5: Project Initialization (April 27 - May 3)
- **Mon, Apr 27:** Conducted a final review of the file structure. I moved vendor-specific scripts to a dedicated `bat/` directory to keep the main `js/` folder clean.
- **Tue, Apr 28:** Initialized the Git repository and performed the first "Initial commit for PLAN website prototype". This marked the formal start of version control for the project.
- **Wed, Apr 29:** Refined the initial commit by adding a comprehensive `README.md` and ensuring that all sensitive configuration files were added to `.gitignore`.
- **Thu, Apr 30:** Fixed minor CSS layout shifts identified during the first deployment to a staging server. I adjusted the z-index of the mobile menu to prevent overlapping.
- **Fri, May 1:** Holiday / Conducted self-study on advanced Bootstrap utility classes to further reduce the amount of custom CSS required.

### Week 6: Asset & Plugin Integration (May 4 - May 10)
- **Mon, May 4:** Implemented image lazy-loading for the gallery and member sections to optimize the initial page load speed.
- **Tue, May 5:** Corrected font path issues in `fonts.css`. I ensured that all web fonts (Material Icons, FontAwesome) were loading correctly across different browsers.
- **Wed, May 6:** Integrated the RD Mailform plugin. I configured the frontend validation to provide real-time feedback to users filling out the enquiry forms.
- **Thu, May 7:** Set up PHPMailer for the backend of the contact forms. I tested the integration with a local SMTP server to verify that emails are correctly formatted.
- **Fri, May 8:** **Weekly Milestone:** Finalized the integration of all external plugins. The contact system is now fully functional, allowing for seamless user enquiries.

### Week 8: Phase 1 & 2 Development (May 11 - May 24)
- **Mon, May 11 - Sun, May 17:** Focused on the "Phase 1 Update". I implemented the core landing page sections and refined the navigation. **Milestone:** Phase 1 committed on May 17th.
- **Mon, May 18:** Continued refining Phase 1; corrected alignment in the "Events" grid and updated the footer links.
- **Tue, May 19:** Refactored the mobile menu drawer. I resolved a critical bug where long text was overflowing into the hero images on smaller devices.
- **Wed, May 20:** Developed the "About Us" dropdown and the dedicated "Members" page. I used a responsive grid to display the executive committee members.
- **Thu, May 21:** Integrated NIPITECS 2026 conference details. I added the registration call-to-action and updated the footer with conference-specific contact info.
- **Fri, May 22:** **Weekly Milestone:** Completed Phase 2 Update. The site now features a full blog section, an FAQ page, and a dedicated events sub-portal.

### Week 9: Dark Mode & Mobile Optimization (May 25 - May 31)
- **Mon, May 25:** Initiated a global fix for dead links. I updated image extensions from `.jpg` to `.png` where necessary and corrected relative paths for PDF documents.
- **Tue, May 26:** Improved the logo arrangement in the "Industry Sponsors" section. I also updated the mobile menu background to the official "Dark Blue" color for better contrast.
- **Wed, May 27:** **Weekly Milestone:** Deployed "Phase 3 Update" and "Navbar Update". I added navigation arrows to the events section to improve discoverability.
- **Thu, May 28:** Tackled a major mobile responsiveness issue. I manually added `rd-navbar-submenu-toggle` to all templates to ensure dropdowns work on touch devices.
- **Fri, May 29:** Cleaned up the CSS by removing redundant `fs-5` and `fs-6` classes. This reduced the CSS file size and simplified the styling hierarchy.
- **Sat, May 30:** Finalized the "Button Update". I ensured all primary buttons use the PLAN Green color in Dark Mode while maintaining brand consistency in Light Mode.

### Week 10: Framework Migration: Django → Laravel (June 1 - June 3)

- **Mon, June 1:** Kicked off the full migration from the old Django-based frontend to Laravel Blade. The original site was written in Django templating — `{{ variable }}` tags, `{% url 'name' %}` for routing, and `for`/`if` block tags everywhere — which meant every single view had to be rewritten. I started by mapping out all 18 public routes in `routes/web.php` using Laravel's `Route::view()` and `Route::get()` with named routes: home, about, blog, article detail, gallery, contact, careers, projects, services, products, testimonials, privacy policy, search results, 404, and coming-soon. Used Laravel's route-model binding where applicable so URLs stay clean and semantic. For the base layout, I created `resources/views/public/layouts/base.blade.php` with Bootstrap 5, Font Awesome, Google Fonts, and Owl Carousel loaded via CDN instead of local asset files — keeps the repo lighter and version management easier. Set up `@yield('content')` sections and `@stack('scripts')` for per-page JS injection.

- **Tue, June 2:** Set up Laravel Breeze for authentication scaffolding — it gave me Tailwind CSS, Vite for asset bundling, and pre-built auth views (login, register, password reset, email verification) right out of the box. I then migrated every public-facing template from Django syntax to Blade. This meant going through each `*.html` file in the old templates folder and:
  - Swapping `{{ variable }}` → `{{ $variable }}`
  - Converting `{% url 'blog' %}` → `{{ route('blog') }}`
  - Replacing `{% for item in items %}`...`{% endfor %}` → `@foreach($items as $item)`...`@endforeach`
  - Changing `{% if condition %}`...`{% endif %}` → `@if($condition)`...`@endif`
  - Fixing `{% include 'partial' %}` → `@include('public.includes.partial')`
  - Escaping `@` signs in RD Mailform `data-constraints` attributes so Blade didn't choke on `@Email` and `@Required`
  
  Also replaced all hardcoded `/static/` image paths with Laravel's `asset()` helper so assets resolve correctly regardless of the environment. The whole thing touched about 30+ view files and all their partial includes — navbar, footer, newsletter signup, slider, and alert components.

- **Wed, June 3:** **Weekly Milestone:** Sorted out asset URL generation for ngrok. The problem was that ngrok gives you a different public URL every session, and Laravel's `asset()` helper was generating URLs pointing to `localhost` instead of the ngrok host. Fixed it by setting `APP_URL` to empty in the `.env` so `asset()` falls through to the request host, then configured the `TrustProxies` middleware to trust all proxies — this makes Laravel read `X-Forwarded-Host` and `X-Forwarded-Proto` headers from ngrok so all CSS, JS, and image links work perfectly through the tunnel. Also squashed a weird bug where the entire homepage was invisible — the `.page` wrapper had `opacity: 0` in the CSS, apparently left over from a JS fade-in animation that never made it into the final build. Removed that property so content renders immediately on page load.

### Week 11: Admin Panel & Full CRUD Suite (June 4 - June 10)

- **Thu, June 4:** Spent the day designing the admin panel architecture before writing any code. Laid out the full database schema to map how all the content types relate to each other — Projects have many project images, Services have service processes, Awards and Recognitions sit under the company profile, FAQ categories nest multiple questions, blog Articles belong to Authors and contain multiple Paragraphs, Leads and Newsletters capture inbound enquiries, and Gallery items are organised for frontend display. Decided on **AdminLTE v4** for the admin interface because it's battle-tested for data-dense dashboards and plays nicely with Laravel's Blade system. Also sketched out the route structure — everything namespaced under `/admin` with separate resource controllers for each module.

- **Fri, June 5:** **Weekly Milestone:** Dropped the full admin panel foundation. Integrated AdminLTE v4 assets (CSS, JS, chart widgets, sidebar components) into the admin layout at `resources/views/admin/layouts/app.blade.php`. Built a custom **`CheckRole` middleware** in `app/Http/Middleware/CheckRole.php` that checks for `is_admin` or `is_staff` flags on the authenticated user — this gets registered in `bootstrap/app.php` and applied to the entire `/admin` route group so unauthorised users can't sneak in. Then wrote **23 database migration files** covering every entity in the schema plan:
  - `company_details`, `company_profiles`, `countries`, `states`, `cities`
  - `clients`, `projects`, `project_images`, `partners`
  - `services`, `service_processes`
  - `awards`, `recognitions`
  - `staff`, `managers`
  - `authors`, `articles`, `paragraphs`
  - `leads`, `newsletters`
  - `faq_categories`, `faq_questions`
  - `gallery_items`
  
  Also refactored the existing `users` table migration — replaced the generic `name`/`role` columns with proper fields: `first_name`, `last_name`, `username`, `phone_number`, `image`, plus boolean flags for `is_admin`, `is_staff`, and `is_active`. Updated the `User` model and factory to match. Used Laravel's `Schema::create()` and `Schema::table()` with fluent column builders, setting up foreign keys with `cascadeOnDelete` where appropriate.

- **Sat, June 6 – Sun, June 7:** Weekend break.

- **Mon, June 8:** Built out the admin view layer. Created the base admin Blade layout with the AdminLTE sidebar, top navbar, content wrapper, and footer — all using `@yield` and `@section` blocks so each page just drops in its content. Set up the **custom login and registration views** under `resources/views/admin/auth/` with validation logic in dedicated controller methods, so the admin auth flow feels purpose-built rather than generic Breeze scaffolding. Then started on the **Awards module**: created the `create.blade.php` and `edit.blade.php` forms using AdminLTE's card and form components, plus the `index.blade.php` listing with a DataTable-ready table. Did the same initial scaffolding for **Recognitions** — form fields for title, description, date, and image upload, all with Bootstrap form controls and client-side validation via HTML5 attributes (`required`, `maxlength`, `accept="image/*"`). Got both CRUDs rendering and accepting input end-to-end.

- **Tue, June 9:** Wired up the backend logic to make everything actually persist. For **Awards**, created `AwardController` with `index()`, `create()`, `store()`, `edit()`, `update()`, and `destroy()` methods, a `StoreAwardRequest` / `UpdateAwardRequest` form request class with validation rules (title required, description required, image nullable|image|mimes:jpeg,png,jpg), and resource routes. Used Laravel's `Eloquent ORM` for all database interactions — `Award::all()`, `Award::findOrFail($id)`, `$request->validated()`, and image uploads via `$request->file('image')->store('awards', 'public')`. Did the **Recognitions** module the same way with its own controller and form requests. Built the **Company Settings** module — created a single `CompanyDetail` model (since it's a singleton record), a settings form with fields for company name, address, phone, email, social media links, and a controller that uses `firstOrCreate()` so the form always works whether or not a record exists yet.

- **Wed, June 10:** **Weekly Milestone:** Heavy CRUD day — this was the big push that brought most of the admin panel to completion. Here's the full breakdown:
  - **Projects & Services:** Full admin CRUD with dedicated controllers, form request validators, resource routes, and index/create/edit views. Used Laravel's `Route::resource()` for clean RESTful routing. Projects include a relationship to `ProjectImage` via `hasMany`, so the create form has a file upload section for multiple images.
  - **Authors:** Created the `AuthorController`, migration-based foreign key to `users`, and form views with fields for bio, avatar, social links, and specialisation.
  - **Blog/CMS:** Built `ArticleController` and `ParagraphController` — articles have a `belongsTo` relationship with authors and a `hasMany` relationship with paragraphs. The admin can write articles, assign authors, and add content sections. Used WYSIWYG-friendly textareas and HTML5 contenteditable-ready structures.
  - **Gallery:** `GalleryItemController` with image upload via Laravel's Filesystem (public disk), form request validation for file types and sizes, and a frontend `gallery.blade.php` view that pulls images dynamically with lazy-loading.
  - **FAQ:** Created `FaqCategoryController` and `FaqQuestionController` — categories are displayed as Bootstrap accordion items on the frontend, with questions nested inside each panel. Added modal-based create/edit forms in the admin panel so admins can manage FAQs without leaving the list view.
  - **Leads:** Migration with fields for name, email, phone, message, and `is_read` status. Created the listing view in admin with a read/unread toggle.
  - Also resolved a handful of **merge conflicts** in the CMS views since BENDY PAUL and I were both editing author and blog templates in parallel — used `git mergetool` to pick the right changes and keep both contributors' work.

### Week 12: Post-CRUD Polish & Documentation (June 11 - June 16)
- **Thu, June 11:** Completed the **HP LIFE Introduction to AI** course. It covered the full spectrum of artificial intelligence fundamentals — started with the history and evolution of AI, then moved into **Machine Learning** (supervised vs unsupervised learning, regression vs classification, training/test splits, and overfitting), **Natural Language Processing** (tokenisation, sentiment analysis, bag-of-words, and how models like transformers process text), **Deep Learning** (neural network architecture, activation functions, backpropagation, CNNs for image recognition, and RNNs for sequential data), **Computer Vision** (object detection, image classification, facial recognition), and **Ethics in AI** (bias in training data, explainability, and responsible AI deployment). The course included interactive simulations where you could tweak model parameters and see how accuracy changed in real time. Completed the final assessment and collected the certificate.

- **Fri, June 12:** Public holiday — no work done.

- **Sat, June 13 – Sun, June 14:** Weekend break.

- **Mon, June 15:** Onboarding session for **BGT AntsPro** — the company's proprietary management ecosystem. It's a modular internal system with four core components:
  1. **Staff Management** — handles employee records, attendance tracking, role assignments, performance logs, and leave requests. Learnt how the system maintains a central staff directory with role-based access so HR can manage profiles while regular staff can only view their own data.
  2. **Equipment Management** — tracks all company assets (laptops, tools, office gear) with assignment history, maintenance schedules, and check-in/check-out workflows. Each piece of equipment has a lifecycle status — available, assigned, under repair, or decommissioned.
  3. **Project Management** — end-to-end project lifecycle tracking from initiation to close-out. Includes milestone tracking, task assignment, deadline management, and document attachment per project. Understood how AntsPro links project budgets to the cash management module so every expense is traceable.
  4. **Cash Management** — handles company finances: accounts, payment records, expense categories, invoicing, and reconciliation reports. Learnt how transactions are logged with timestamps and linked to specific projects or departments for accountability.
  
  After the walkthrough, I built the **PPA AntsPro Project Assessment Form** using HTML5. The form includes sections for project identification (client name, project title, project code), scope assessment (project type, category, complexity rating), team allocation (proposed staff count, skill requirements, estimated man-hours), financial evaluation (budget estimate, cost categories, payment terms), and risk assessment (potential risks, mitigation strategies, priority level). Used semantic HTML elements (`<fieldset>`, `<legend>`, `<label>`, `<input>`, `<select>`, `<textarea>`) with proper `for` attributes for accessibility. Added HTML5 validation attributes — `required`, `min`, `max`, `pattern` for specific fields, `type="date"` for date pickers, and `type="number"` with step values for financial inputs. Organised the layout with clear section dividers and a responsive grid so it works on both desktop and tablet screens.

- **Tue, June 16:** **Weekly Milestone:** Introduction to the company's project management stack. Got set up on **Slack** — joined the relevant channels (#general, #development, #antspro, #design, #announcements), learnt about thread-based messaging, channel naming conventions, and how the team uses Slack for async stand-ups and quick technical discussions instead of clogging up email. Then onboarded onto **ClickUp** for task and sprint management. Learnt how the team structures their workflow:
  - **Spaces** for high-level departments (Development, Operations, Admin)
  - **Folders** within spaces for specific projects (BGT Website, AntsPro, PPA)
  - **Lists** for sprint cycles or work phases
  - **Tasks** with assignees, due dates, priority labels (Urgent, High, Normal, Low), custom statuses (To Do, In Progress, In Review, Done), and subtasks for granular breakdown
  - **Docs** within ClickUp for lightweight project documentation
  - **Dashboards** for sprint burndown charts and workload overviews
  
  Created my account, explored the board views (List, Board/Kanban, Calendar, Gantt), and understood how the team tracks progress and runs retrospectives at the end of each sprint.
