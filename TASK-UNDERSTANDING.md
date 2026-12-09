# WordPress Practical Assignment – Task Understanding

## 1. Project Overview

The objective is to develop a responsive university website using a custom WordPress theme based on the supplied Figma design.

The project includes a homepage, programme listing pages, programme detail pages, a lead generation form, and a thank-you screen.

All functionality is developed using custom code without relying on third-party WordPress plugins.

## 2. Main Requirements

### A. Custom WordPress Theme

- Develop a custom university website theme.
- Follow the supplied Figma design.
- Create reusable template parts.
- Ensure responsive layouts for desktop, tablet, and mobile.
- Follow WordPress coding standards.

### B. Programmes Management

- Register a custom post type named `program`.
- Register a hierarchical taxonomy named `program-type`.
- Create Undergraduate and Postgraduate categories.
- Add at least 10 sample programmes, with five in each category.

### C. Programme Custom Fields

Each programme must support:

- Academic Year
- Duration
- Content Sections repeater
- Section Title
- Section Description
- Optional Section Image

### D. Custom React Admin Interface

- Build a React-based programme editor.
- Allow administrators to edit academic year and duration.
- Allow administrators to add and remove content sections.
- Support optional media uploads.
- Save programme information using the WordPress REST API.

### E. Frontend Programme Pages

Required routes:

- `/programmes/`
- `/programmes/undergraduate/`
- `/programmes/postgraduate/`
- `/programmes/{program-slug}/`

Programme cards must display:

- Featured image
- Programme title
- Description

Programme detail pages must display programme information, content sections, programme type, and navigation links.

### F. Programme Filtering

- Implement All, Undergraduate, and Postgraduate filters.
- Use the WordPress Interactivity API.
- Filter programmes without a full page reload.
- Update the browser URL.
- Support browser Back and Forward navigation.
- Display loading and empty states.

### G. Lead Generation Form

- Implement an Apply Now / Enquire Now interaction.
- Display a lead form popup.
- Provide a Thank You screen after successful submission.
- Validate and sanitize submitted data.

### H. Click Tracking

Track clicks on:

- Programme cards
- Filter buttons
- Navigation links
- Breadcrumbs
- Programme type links
- Back to Programmes
- Apply Now
- Enquire Now

Tracking requirements:

- Use `data-track` attributes.
- Use delegated JavaScript event handling.
- Send tracking data to a custom WordPress REST API endpoint.
- Store events as JSON Lines.
- Protect the log directory.
- Validate and sanitize tracking payloads.
- Avoid collecting sensitive personal information.

Log location:

`wp-content/uploads/logs/data-track.log`

## 3. Technical Approach

- WordPress custom theme development.
- PHP for theme functionality and templates.
- HTML and CSS for frontend layouts.
- JavaScript for frontend interactions.
- React for the custom admin editor.
- WordPress REST API for data operations.
- WordPress Interactivity API for programme filtering.
- Git and GitHub for version control and collaboration workflow.

## 4. Git Branching Strategy

The required branch workflow is:

`main → uat → dev → feature/*`

Development is performed on feature branches.

Pull request sequence:

1. Feature branch into dev.
2. Dev into uat.
3. Uat into main.

No direct commits should be made to main, uat, or dev.

## 5. Completion Checklist

- [ ] Custom theme implemented.
- [ ] Homepage implemented.
- [ ] Programme post type implemented.
- [ ] Programme taxonomy implemented.
- [ ] Ten sample programmes created.
- [ ] React admin editor implemented.
- [ ] Repeater fields implemented.
- [ ] Programme archive implemented.
- [ ] Programme detail page implemented.
- [ ] Programme filters implemented.
- [ ] Lead form implemented.
- [ ] Thank You screen implemented.
- [ ] Click tracking implemented.
- [ ] Tracking log verified.
- [ ] Responsive design tested.
- [ ] GitHub branching and pull requests completed.
- [ ] README documentation completed.
- [ ] AI usage documentation completed.
- [ ] Final demonstration video recorded.

## 6. Final Deliverables

The final submission should include:

- Complete custom WordPress theme source code.
- Source and compiled build files.
- README setup and build instructions.
- Task understanding document.
- AI prompts and usage disclosure.
- Database or WXR export if required.
- At least 10 sample tracking log entries.
- GitHub repository with required branches and merged pull requests.
- Figma preview link where available.
- Assignment demonstration video.
