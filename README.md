# Enamel House: a WordPress and Elementor clinic site

A demo website for a made-up dental clinic in Gwalior, India. It has a custom theme, a companion plugin, and Elementor widgets written in PHP. The look comes from the glazed tiles of Man Singh Palace in Gwalior Fort.

## What it does

- **Symptom picker** on the home page that carries the visitor's reason into the booking form.
- **Appointment and contact forms** that are checked on the server, saved in the dashboard under Requests, and emailed to the site administrator.
- **Treatments** as their own content type, so staff can edit them without touching a layout.
- **Three Elementor widgets**: Symptom picker, Treatments list and Clinic form. They work with free Elementor.
- **Fallback layout**: the demo pages still work if Elementor is switched off.
- **One-click demo setup** under Tools, for hosts without a command line.

## Structure

| Path | Purpose |
| --- | --- |
| `wp-content/themes/enamel-house` | Templates, styles, fonts, clinic details in the Customizer |
| `wp-content/plugins/enamel-house-core` | Content types, forms, widgets, demo setup |

Content types and forms live in the plugin so that changing the theme does not lose data.

## Install

1. Install WordPress 6.5 or later on PHP 8.0 or later.
2. Install and activate the free **Elementor** plugin.
3. Copy the theme and plugin folders into `wp-content`, then activate both.
4. Open **Tools > Clinic demo setup** and choose **Create demo pages**.
5. Set the phone, address and hours under **Appearance > Customize > Clinic details**.

Many free hosts block outgoing mail. Requests are saved either way, and a request shows a warning if its email could not be sent. An SMTP plugin fixes this.

## Form handling

Each submission passes a nonce check, a hidden spam-trap field, server-side validation and a limit of five requests an hour per connection. Requests are visible to administrators only and are not in the REST API.

## Licence

Code: GPL-2.0-or-later. Fonts: Baloo 2 and Mukta, SIL Open Font License (texts in the theme's `assets/fonts`).
