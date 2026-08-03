# Case Studies — Feature Plan & 3-Developer Task Division

> Based on inspection of the existing codebase patterns (Projects, Blog/Articles, Services).

---

## Architecture Overview

Case Studies live in the **CMS section** of the admin (`admin/cms/case-studies`), alongside Blog/Articles. A Case Study is a long-form, rich-content editorial piece **tied to an existing Project and Service**, detailing real work delivered for a client.

```
ADMIN SIDEBAR
└── CMS
    ├── Authors        (existing)
    ├── Blog           (existing)
    └── Case Studies   ← NEW
```

---

## 1. Database Schema & Architecture

### Table: `case_studies`

```php
Schema::create('case_studies', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained('projects')->onDelete('restrict');
    $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('set null');
    $table->string('title');
    $table->string('slug')->unique();
    $table->string('cover_image')->nullable();           // single hero image (stored on R2)
    $table->text('summary');                             // short excerpt shown on listing cards
    $table->longText('content')->nullable();             // rich HTML body (CKEditor)
    $table->string('outcome')->nullable();               // key metric e.g. "30% Cost Reduction"
    $table->boolean('is_published')->default(false);     // draft / publish toggle
    $table->timestamps();
});
```

---

## 2. Equal Work Division (3 Developers)

To ensure smooth parallel development without merge conflicts, the implementation is split **equally into 3 independent work packages**:

```
 ┌─────────────────────────┐     ┌─────────────────────────┐     ┌─────────────────────────┐
 │       DEVELOPER 1       │     │       DEVELOPER 2       │     │       DEVELOPER 3       │
 │   Backend Foundation    │ ──► │     Admin CMS Panel     │ ──► │  Public Portal & Views  │
 │  Schema, Model & Routes │     │   CRUD & Admin Views    │     │ Listing, Details & CSS  │
 └─────────────────────────┘     └─────────────────────────┘     └─────────────────────────┘
```

---

### 🟢 DEVELOPER 1: Backend Foundation & Data Architecture
**Focus**: Database, Eloquent Model, Validation Request, Web Routes & Seeder.

| Task | Target File | Description |
|---|---|---|
| 1. Migration | `database/migrations/xxxx_xx_xx_create_case_studies_table.php` | Create `case_studies` table with relationships to `projects` and `services`. |
| 2. Eloquent Model | `app/Models/Cms/CaseStudy.php` | Define fillable properties, boolean casts (`is_published`), `belongsTo(Project::class)`, and `belongsTo(Service::class)`. |
| 3. Form Request | `app/Http/Requests/Admin/Cms/StoreCaseStudyRequest.php` | Write validation rules for create and edit forms (unique slug, file validation, required fields). |
| 4. Web Routes | `routes/web.php` | Add 6 Admin resource routes under `admin/cms/case-studies` + 2 Public routes (`/case-studies` and `/case-studies/{slug}`). |
| 5. Database Seeder | `database/seeders/CaseStudySeeder.php` | Create dummy sample data for testing during development. |

---

### 🔵 DEVELOPER 2: Admin Management (CMS Panel)
**Focus**: Admin CRUD Controller, Admin Blade Views, R2 Uploads & Sidebar Nav.

| Task | Target File | Description |
|---|---|---|
| 1. Admin Controller | `app/Http/Controllers/Admin/Cms/CaseStudyController.php` | Implement `index`, `create`, `store`, `edit`, `update`, `destroy` methods with Cloudflare R2 file storage under `case-studies/`. |
| 2. Admin Index View | `resources/views/admin/cms/case-studies/index.blade.php` | Build DataTable list showing cover thumbnail, title, project/client name, service, published badge, and action buttons. |
| 3. Admin Create View | `resources/views/admin/cms/case-studies/create.blade.php` | Create form with project/service dropdowns, auto-slug JS, cover image upload preview, and CKEditor integration for content. |
| 4. Admin Edit View | `resources/views/admin/cms/case-studies/edit.blade.php` | Build pre-filled edit form with existing cover image preview and image replacement logic. |
| 5. Sidebar Layout | `resources/views/admin/layouts/app.blade.php` | Add "Case Studies" nav item under the CMS header with `bi-journal-richtext` icon and active state routing. |

---

### 🟠 DEVELOPER 3: Public Portal & Customer Experience
**Focus**: Public Controller Logic, Public Listing View, Public Detail View & Custom CSS.

| Task | Target File | Description |
|---|---|---|
| 1. Public Controller | `app/Http/Controllers/Public/PageController.php` | Add `caseStudies()` (paginated published list) and `caseStudy($slug)` (single detail query with relations) methods. |
| 2. Public Listing View | `resources/views/public/case-studies/index.blade.php` | Build breadcrumbs hero, 3-column card grid (cover image, service tag, title, summary excerpt, outcome badge, CTA), and pagination. |
| 3. Public Detail View | `resources/views/public/case-studies/show.blade.php` | Build single case study view: hero banner, overview panel, project details strip (Client, Location, Date, Service), rich CKEditor content body. |
| 4. Public Stylesheet | `public/css/case-studies.css` | Create custom stylesheet matching company aesthetics (navy/orange brand colors, card hover animations, outcome badges, responsive grid). |
| 5. Layout Linkage | `resources/views/public/layouts/base.blade.php` | Link `case-studies.css` in head tag and add header navigation link if applicable. |

---

## 3. Deliverables Summary Matrix

| File / Component | Developer | Action |
|---|---|---|
| `database/migrations/..._create_case_studies_table.php` | **Developer 1** | **Create** |
| `app/Models/Cms/CaseStudy.php` | **Developer 1** | **Create** |
| `app/Http/Requests/Admin/Cms/StoreCaseStudyRequest.php` | **Developer 1** | **Create** |
| `routes/web.php` | **Developer 1** | **Modify** |
| `database/seeders/CaseStudySeeder.php` | **Developer 1** | **Create** |
| `app/Http/Controllers/Admin/Cms/CaseStudyController.php` | **Developer 2** | **Create** |
| `resources/views/admin/cms/case-studies/index.blade.php` | **Developer 2** | **Create** |
| `resources/views/admin/cms/case-studies/create.blade.php` | **Developer 2** | **Create** |
| `resources/views/admin/cms/case-studies/edit.blade.php` | **Developer 2** | **Create** |
| `resources/views/admin/layouts/app.blade.php` | **Developer 2** | **Modify** |
| `app/Http/Controllers/Public/PageController.php` | **Developer 3** | **Modify** |
| `resources/views/public/case-studies/index.blade.php` | **Developer 3** | **Create** |
| `resources/views/public/case-studies/show.blade.php` | **Developer 3** | **Create** |
| `public/css/case-studies.css` | **Developer 3** | **Create** |
| `resources/views/public/layouts/base.blade.php` | **Developer 3** | **Modify** |

---

## Key Technical Decisions

> [!NOTE]
> **No duplicate client entity**: Reuses the existing `project->client` relationship.
> **Image Storage**: Uploads go to `case-studies/` path on Cloudflare R2 disk.
> **Nullable Service**: `service_id` is optional to support cross-service case studies.
