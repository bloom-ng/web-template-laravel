# Bloom Media Laravel Starter Kit

## Overview
A modern, feature-rich Laravel starter kit designed for speed and aesthetics.

## Features Implemented

### 1. Public Pages
- **Homepage**: Responsive hero section with modern gradients and layout.
- **Contact**: Functional contact form saved to database.
- **Blog**: Full blog system with index and detail views, styled with typography plugin.
- **Sitemap**: Auto-generated XML sitemap at `/sitemap.xml`.

### 2. Components
- **Chatbot**: A floating Alpine.js widget that simulates a chat experience.
- **Layout**: Unified Header/Footer with blur effects and responsive navigation.

### 3. Dynamic Admin Panel
We created a custom `make:admin-crud` command to generate admin interfaces instantly.

#### Dashboard
Located at `/admin/dashboard`. Shows stats for Posts and Contacts.

#### Generators
You can generate new admin sections for any model using:
```bash
php artisan make:admin-crud ModelName
```
We have already generated:
- **Posts**: Manage blog content.
- **Contact Entries**: View form submissions.

## How to Test

1. **Serve the App**:
   ```bash
   php artisan serve
   npm run dev
   ```

2. **Visit Pages**:
   - Home: `http://127.0.0.1:8000`
   - Blog: `http://127.0.0.1:8000/blog`
   - Contact: `http://127.0.0.1:8000/contact`
   - Admin: `http://127.0.0.1:8000/admin/dashboard`

3. **Verify Admin**:
   - Go to `/admin/posts` and try creating a new post.
   - Go to `/admin/contact-entries` to see submissions from the contact form.

## Tech Stack
- **Framework**: Laravel 11
- **Styling**: TailwindCSS
- **Interactivity**: Alpine.js
- **Database**: SQLite (default)
