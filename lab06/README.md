# Week 06: Web Accessibility and Web Ethics Audit

This folder contains the updated version of the web page originally created in Week 05, evaluated and improved according to WCAG (Web Content Accessibility Guidelines) standards and ethical web design principles.

## Reflection questions:

### 1. How can you improve accessibility for all users?

- Alt Text: Add short, descriptive alt text to images and `<figure>` elements so screen readers can describe them to vision-impaired users.

- Color Contrast and Indicators: Use high-contrast text and never rely on color alone to convey meaning-combine it with text labels, bolding, or underlines.

- Semantic Headings: Structure content sequentially with proper heading tags (`<h1>-<h6>`) without skipping levels to aid screen reader navigation.

- Keyboard Accessibility: Ensure all interactive elements, links, and forms can be operated via keyboard alone, and always provide visible focus indicators.

- Readable Typography: Choose clean sans-serif fonts with generous line and letter spacing, avoiding all-caps, fancy scripts, or dense walls of text.

- Automated Testing: Run regular accessibility audits using tools like WebAIM WAVE, Google Lighthouse, or Microsoft Accessibility Checker.

### 2. Are there any ethical concerns (privacy, clarity, or user experience) to address?

- Data Privacy and Security: Collect only essential personal details (e.g., name, contact, DOB) and process all form data securely to protect applicant privacy.

- Transparent UX (No Dark Patterns): Keep forms and navigation straightforward and honest, using explicit input labels and clear design rather than misleading patterns.

- Authentic Cultural Representation: Contextualize Acknowledgement of Country or Indigenous inclusion statements authentically—avoid using them as mere decorative tokens.

- Academic and Professional Integrity: Always credit external code sources, libraries, and AI assistance, as unacknowledged borrowing constitutes plagiarism.

### 3. What changes could make your design more inclusive and responsible?

- Universal Design: Follow inclusive design principles so the website is usable by everyone, regardless of age, background, or physical ability.

- Responsive Layouts: Use CSS Flexbox, Grid, and media queries to ensure smooth adaptation across all screen sizes and zoom levels without horizontal scrolling.

- Semantic Web Architecture: Use proper HTML5 tags (`<section>, <article>, <nav>, <figure>`) instead of generic `<div>` tags to provide structural meaning for screen readers and SEO.


## The list of accessibility and ethics changes you made
- Contrast Fixed: Updated your heading and .special class colors to darker, accessible hex codes (#b30000 and #994d00).

- Anchor Links Verified: Confirmed how single-page jump links correctly match with corresponding id attributes.