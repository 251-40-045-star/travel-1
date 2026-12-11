# Bangla Horizon Travel — Website Preview

A responsive travel website preview with destination filters, an itinerary accordion, a group trip price estimator, and the accompanying WordPress theme and booking plugin.

## Live preview

https://251-40-045-star.github.io/travel-1/

## Included files

- `index.html` — GitHub Pages entry page (static preview)
- `preview.html` — original static preview
- `bangla-horizon-travel/` — WordPress theme source, including CSS and JavaScript
- `horizon-travel-booking/` — WordPress plugin source for destinations, itineraries, and booking form shortcodes
- `.github/workflows/pages.yml` — deploys the static preview from the repository root

## GitHub Pages

The workflow deploys the repository root on pushes to `main`. In **Settings → Pages**, select **GitHub Actions** as the build and deployment source, then rerun the deployment from **Actions**. Later pushes deploy automatically.

GitHub Pages serves only the static HTML/CSS/JavaScript preview. It cannot run PHP or WordPress. To use the theme and plugin, install them separately on a WordPress host with PHP enabled.

## Booking form

The static preview calculates an estimated trip cost and displays a demo message. It does not submit or store bookings. The WordPress plugin currently provides frontend shortcodes but does not persist booking submissions either.