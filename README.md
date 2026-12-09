# University of Aberdeen Mumbai – WordPress Theme

## 1. Project Overview

A responsive university website developed using a custom WordPress theme based on the supplied Figma design.

The project includes programme management, dynamic programme pages, frontend filtering, a lead generation form and click tracking.

## 2. Technologies Used

- WordPress
- PHP
- HTML5
- CSS3
- JavaScript
- React
- WordPress REST API
- WordPress Interactivity API
- Git and GitHub

## 3. Installation

1. Install and start XAMPP.
2. Set up a local WordPress installation.
3. Copy the `university-theme` folder into:

   `wp-content/themes/`

4. Open WordPress Admin.
5. Navigate to Appearance → Themes.
6. Activate the University Theme.
7. Navigate to Settings → Permalinks and click Save Changes.

## 4. Programs Module

Custom Post Type: `program`

Taxonomy: `program-type`

Programme categories:
- Undergraduate
- Postgraduate

Custom fields:
- Academic Year
- Duration
- Content Sections
- Section Title
- Section Description
- Optional Section Image

The custom React admin interface manages programme metadata and repeatable content sections.

## 5. Frontend Routes

| Page | Route |
|---|---|
| Programme Listing | `/programmes/` |
| Undergraduate | `/programmes/undergraduate/` |
| Postgraduate | `/programmes/postgraduate/` |
| Programme Detail | `/programmes/{program-slug}/` |

## 6. Frontend Features

- Responsive programme cards.
- Dynamic programme detail pages.
- Undergraduate and Postgraduate filtering.
- WordPress Interactivity API integration.
- Browser URL updates and history navigation.
- Apply Now and Enquire Now interactions.
- Lead form popup and Thank You screen.

## 7. Click Tracking

Click tracking uses custom `data-track` attributes and JavaScript event delegation.

REST API endpoint:

`/wp-json/programs/v1/track`

Log file location:

`wp-content/uploads/logs/data-track.log`

Tracking data is stored in JSON Lines format.

The implementation includes payload validation, sanitization, rate limiting, file locking and log-directory protection.

## 8. Build Instructions

The project uses `@wordpress/scripts`.

Install dependencies:

```bash
npm install
```

Build the theme assets:

```bash
npm run build
```

The build output is generated in the `build/` directory.

The JavaScript build is also configured to run through GitHub Actions using Node.js 24 because of local Windows 7 compatibility limitations.

## 9. Git Branching Strategy

The project follows this workflow:

`main → uat → dev → feature/*`

Pull request sequence:

1. Feature branch → dev
2. dev → uat
3. uat → main

Development work is performed on feature branches.

## 10. Project Folder Structure

```text
university-theme/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── build/
├── inc/
├── src/
│   └── admin/
│   └─── programmes-filter.js
├── template-parts/
├── functions.php
├── front-page.php
├── archive.php
├── archive-program.php
├── single-program.php
├── taxonomy-program-type.php
├── header.php
├── footer.php
├── style.css
├── package.json
└── README.md
```

## 11. Sample Data and Testing

The project includes at least 10 sample programmes across Undergraduate and Postgraduate categories.

Before submission, verify:
- Programme creation and editing.
- Metadata saving.
- Programme listing and detail pages.
- Filtering and browser navigation.
- Lead form submission.
- Click tracking and log generation.
- Responsive layouts.

## 12. Deliverables

- Custom WordPress theme source code.
- Compiled build files.
- Task Understanding document.
- AI prompts and usage disclosure.
- Tracking log samples.
- Database or WXR export if required.
- GitHub repository and merged pull requests.
- Figma design reference.
- Demonstration video.