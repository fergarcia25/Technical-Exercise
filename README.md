featured-cases-theme/
├─ style.css
├─ functions.php
├─ index.php
├─ header.php
├─ footer.php
├─ page-featured-cases.php
└─ README.md

# Featured Cases Theme

## Overview

This solution was built as a minimal custom WordPress theme for the technical exercise.

It includes:

- A custom post type called **Featured Case**
- Two native custom fields using WordPress meta boxes:
  - **Case Type**
  - **Settlement Amount**
- A custom page template to display a list of featured cases
- Automatic creation of 3 dummy Featured Case posts when the theme is activated

## Approach

I used native WordPress functionality instead of external dependencies to keep the solution simple, portable, and easy to review.

### Technical decisions
- `register_post_type()` to create the **Featured Case** post type
- `add_meta_box()` and `save_post` for custom fields
- A dedicated page template (`page-featured-cases.php`) to render the list of cases
- Seed data added on theme activation to ensure at least 3 example posts are available immediately

This approach keeps the implementation lightweight and demonstrates core WordPress development practices clearly.

## Setup Instructions

1. Copy the folder `featured-cases-theme` into:

   `wp-content/themes/`

2. Go to **WordPress Admin > Appearance > Themes**

3. Activate **Featured Cases Theme**

4. Go to **Pages > Add New**

5. Create a page, for example: `Featured Cases`

6. In the page attributes/template selector, choose:

   **Featured Cases Page**

7. Publish the page and visit it on the frontend
