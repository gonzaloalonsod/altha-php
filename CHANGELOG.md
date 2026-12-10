# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.3.0] - 2026-12-09

### Added

- Additive Instagram client (`InstagramClient` / `InstagramClientInterface`) for channel status, hosted connect, disconnect, paginated conversations/messages, and idempotent text replies.
- `AlthaClient::instagram()` shares base URL, API key, and transport. `AlthaClientInterface` is unchanged for WhatsApp consumers.

## [0.2.0] - 2026-11-24

### Added

- `health()` calls `GET /api/v1/health` without an API key.
- Intake thread read, take, release, and send, plus a presigned media URL (`intake:threads`).
- Directory channel and status calls. HTTP 501 is `ApiException`.
- `getPricingQuote()` for `GET /api/v1/pricing/quote`.
- Meta Cloud templates on `sendSecretaryMessage()` via optional `templateName` and `templateLanguage`. Gupshup `templateId` is unchanged.

## [0.1.1] - 2026-09-24

### Changed

- README: canonical production Platform API base URL `https://altha.althoapp.com`; local `https://altha.althoapp.wip`.

## [0.1.0] - 2026-08-01

### Added

- Typed `AlthaClient` for the Altha Platform API (`al_` Bearer / multi-tenant `withApiKey()`).
- `me()` → `GET /api/v1/me` (`ApplicationCredentials` + `products[]`).
- Secretary channel: `getSecretaryChannel()` / `updateSecretaryChannel()`.
- Secretary bot settings: `getSecretaryBot()` / `updateSecretaryBot()`.
- Secretary usage: `getSecretaryUsage()`.
- Outbound WhatsApp: `sendSecretaryMessage()` (session text or template).
- DTOs: `ChannelStatus`, `BotSettings`, `UsageReport`, `OutboundMessageResult`.
- cURL transport with injectable `HttpTransportInterface`.
- Exception hierarchy (`ApiException`, `ConfigurationException`, …).
- PHPUnit, PHPStan level 8, PHP CS Fixer, GitHub Actions CI (PHP 8.2–8.4).

[0.3.0]: https://github.com/gonzaloalonsod/altha-php/releases/tag/v0.3.0
[0.2.0]: https://github.com/gonzaloalonsod/altha-php/releases/tag/v0.2.0
[0.1.1]: https://github.com/gonzaloalonsod/altha-php/releases/tag/v0.1.1
[0.1.0]: https://github.com/gonzaloalonsod/altha-php/releases/tag/v0.1.0
