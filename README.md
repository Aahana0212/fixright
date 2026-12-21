# FixRight

A WordPress website for a home repair business, with a custom theme and a custom enquiry plugin. FixRight is a demo project, not a real business.

## Features

**Enquiry Manager plugin (PHP, MySQL, Alpine.js)**

- Contact form added with the `[enquiry_form]` shortcode
- Form is sent through a custom REST API endpoint, without a page reload
- Enquiries are saved in a custom MySQL table
- Admin page to filter enquiries, change their status or delete them
- Services as a custom post type, used by the website and the form dropdown
- Email to the site admin for every new enquiry
- Spam protection with a hidden field and a limit of 5 enquiries per 10 minutes

**FixRight theme (PHP, Tailwind CSS)**

- Home, services list, single service, page and 404 templates
- Responsive layout, and a menu that can be edited in the dashboard

## Set it up

You need [Local](https://localwp.com), a free app that runs WordPress with PHP and MySQL.

1. In Local, create a new site named `fixright`.
2. Open the site folder, then go to `app/public/wp-content`.
3. Copy `plugins/enquiry-manager` from this project into `wp-content/plugins`.
4. Copy `themes/fixright` from this project into `wp-content/themes`.
5. In the WordPress dashboard, activate **Enquiry Manager** under Plugins, then **FixRight** under Appearance > Themes.

The pages, services and menu are created automatically the first time.

## Screenshots

### Home page
<img width="1917" height="956" alt="image" src="https://github.com/user-attachments/assets/ae3e7fab-474b-45f1-98fd-5b75bccb521c" />


### Contact form
<img width="1917" height="961" alt="image" src="https://github.com/user-attachments/assets/d0202e9b-112d-4c0d-897a-fd58f8b87518" />


### Enquiries dashboard

<img width="1917" height="956" alt="image" src="https://github.com/user-attachments/assets/81784d0a-da10-4d6b-b2bb-ec0d72371103" />

## Change the design

The compiled CSS is included. Node.js is needed only if you add or change Tailwind classes:

```bash
npm install
npm run build
```

Then copy `themes/fixright` to your site again.

## Folder guide

| Path | What it does |
| --- | --- |
| `plugins/enquiry-manager/enquiry-manager.php` | Starts the plugin and creates the table on activation |
| `plugins/enquiry-manager/includes/database.php` | All SQL queries |
| `plugins/enquiry-manager/includes/services.php` | Service custom post type |
| `plugins/enquiry-manager/includes/form.php` | Form shortcode |
| `plugins/enquiry-manager/includes/api.php` | REST endpoint: clean, validate, save, email |
| `plugins/enquiry-manager/includes/admin.php` | Enquiries page in the dashboard |
| `plugins/enquiry-manager/assets/form.js` | Alpine.js code that sends the form |
| `themes/fixright` | Page templates and Tailwind CSS |
