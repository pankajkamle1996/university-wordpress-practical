
# Task Understanding

## 1. Summary

I will build a responsive university website using a custom WordPress theme.
I will develop a Programs module using a Custom Post Type and hierarchical taxonomy.
The module will include Academic Year, Duration and repeatable Content Sections.
I will create a custom React-based admin interface for managing program details.
I will implement custom frontend routes for program listings and individual programs.
I will build reusable program cards and dynamic program detail pages.
I will implement frontend filtering using the WordPress Interactivity API.
I will implement click tracking using a REST API and JSON log files.

## 2. Task Breakdown

| Phase | Work | Estimated Time |
|---|---|---|
| 1 | Task understanding and setup | 30 min |
| 2 | WordPress theme foundation | 30 min |
| 3 | CPT and taxonomy | 45 min |
| 4 | Custom fields and React admin UI | 90 min |
| 5 | Sample programs and metadata | 30 min |
| 6 | Custom frontend routing | 60 min |
| 7 | Program cards and detail page | 60 min |
| 8 | Interactivity API filtering | 60 min |
| 9 | Click tracking and REST API | 60 min |
| 10 | Design, testing and documentation | 75 min |

Total: 8 hours

## 3. Architecture

The project will use a custom classic WordPress theme.

- PHP: WordPress functionality and backend logic.
- React: Custom program editor interface.
- CSS: Responsive website and admin styling.
- JavaScript: Frontend interactions and tracking.
- WordPress REST API: Program data and click tracking.

Planned structure:

- functions.php
- inc/
  - theme-setup.php
  - programs-post-type.php
  - programs-meta.php
  - programs-routing.php
  - programs-tracking.php
- src/
  - admin/
- build/
- assets/
  - css/
  - js/
- template-parts/
- style.css
- index.php
- header.php
- footer.php

## 4. Technical Approach

### A. Development
Use custom PHP functions and WordPress APIs. No third-party plugins will be used.

### B. Data Tracking
Use a reusable PHP helper to generate tracking attributes. Send click events to a custom REST API endpoint and store validated events in a JSON Lines log file.

### C. Interactivity API
Use the WordPress Interactivity API to filter program cards without reloading the page. Update the URL and provide loading and empty states.

## 5. Assumptions

- A classic WordPress theme will be used.
- The Programs CPT will use the public rewrite slug "programmes".
- The taxonomy will be hierarchical.
- The required program types are Undergraduate and Postgraduate.
- The frontend design will follow the supplied Figma reference.
- Sample program content will be created for testing.

## 6. Questions

- Are there specific program names and images that must be used?
- Should the enquiry form submissions also be stored in the database?
- Is there a preferred design for the admin interface beyond the supplied requirements?

## 7. Risks

- Windows 7 compatibility may affect the React build environment.
- Custom rewrite rules may require careful testing to avoid URL conflicts.
- The React repeater and media library integration may take additional time.
- Figma access is currently unavailable on the development computer.

If time is limited, prioritize the required Programs module, routing, admin UI, Interactivity API and click tracking before optional enhancements.
