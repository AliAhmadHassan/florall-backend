# Florall Backend Overview

## Purpose
- Backend for the Florall social-experience platform, specializing in connecting event hosts, fans, advertisers, and collaborators with rich pages, stories, and feeds. The API-first architecture keeps data flowing between mobile clients, an admin back office, and external services while enforcing moderation, analytics, and media controls.

## Stack & Architecture
- **CakePHP 3.4 + PHP 5.6+**: Built atop the CakePHP application skeleton with PSR-4 autoloading, Composer dependency management, and the framework’s MVC conventions for rapid feature delivery.
- **API vs. Back office**: Public endpoints under `/api` return JSON/XML via `RequestHandler`, while `/Backoffice` routes deliver the admin UI. Shared `AppController` hooks detect API payloads and set `_serialize`, keeping render logic consistent for both experience layers.
- **MySQL + SMTP + Logging**: Central configuration files keep production/test MySQL credentials, SMTP details, caching, and logging policies in sync so deployments stay predictable and observable.

## Domain & API Capabilities
- **Identity & relationships**: `users`, `pages`, and `follows` controllers let people register, log in, follow pages, accept invites, and silence or disable accounts while each API action returns structured JSON for clients.
- **Content publishing**: `feeds`, `shares`, `stories`, `panels`, and `publicities` controllers coordinate multi-table metadata, advertisement tagging, and curated stories. The feed timeline loads recent posts from `feeds_today` through `feeds_four_days`, aggregates likes/comments, and surfaces highlighted comments (`FeedsController::getFeeds`).
- **Engagement & moderation**: `likes*`, `comments*`, `complaints`, `activities`, `silences`, and `invites` modules capture reactions, flag content, notify users, and keep the community healthy. Controllers expose count helpers so mobile clients can show live totals without recalculating.
- **Media & catalog**: `flowers`, `colors`, and `eventTypes` endpoints support curated decorations, plus `sharesPhotos`, `panelPhotos`, and `historyMovies` for tightly controlled multimedia spots. The platform also stores `informationTypes`, `contacts`, `categories`, and `subCategories` so admins can group offerings.
- **Search, landings, and support**: `searches`, `landpageContacts`, and `activitiesTypes` APIs keep lead capture, analytics, and admin dashboards reactive.

## Media & Asset Handling
- **Base64 media pipelines**: Custom components convert base64 uploads into on-disk assets, automatically generating multiple DPI versions for images and handling video containers (MP4/WebM) before persisting.
- **Upload guardrails**: An `UploadComponent` enforces file count/extension limits and relocates approved assets under `webroot/img/uploads` to keep the public directory organized.

## Operational & Delivery Touchpoints
- **Composer scripts**: The project wires up `phpunit` testing, `phpcs` code-style checks, and `cs-fix` formatting hooks so quality gates run locally before CI.
- **Continuous integration**: `.travis.yml` ensures builds and style checks execute per push, reinforcing the discipline of the backend.
- **Deployment-friendly config**: Centralized `config/app.php` handles security salts, session defaults, cache adapters, and log channels so new environments inherit the same policies.

## Recruiter Highlights
- API-first, social networking backend with dozens of REST actions covering users, feeds, likes, complaints, invites, search, panels, and advertising.
- Multimedia-aware upload/resize components plus structured route grouping for mobile and admin consumers.
- Tested deployment pipeline with Composer scripts and Travis CI, backed by CakePHP conventions for long-term maintainability.
