# Changelog

All notable changes to `filament-presence` are documented in this file. Each section is written automatically from the GitHub release notes when a release is published — do not edit it by hand.

## v1.2.5 - 2026-12-31

<!-- Release notes generated using configuration in .github/release.yml at 1.x -->
### What's Changed

#### Dependencies

* chore(deps): bump the github-actions group across 1 directory with 2 updates by @dependabot[bot] in https://github.com/happenv-com/filament-presence/pull/23

#### Other

* fix: name presence channels by a key that cannot be derived from the page address by @webard in https://github.com/happenv-com/filament-presence/pull/25
* fix: keep the presence room of the page through a Livewire update by @webard in https://github.com/happenv-com/filament-presence/pull/26

**Full Changelog**: https://github.com/happenv-com/filament-presence/compare/v1.2.4...v1.2.5

## v1.2.3 - 2026-11-11

<!-- Release notes generated using configuration in .github/release.yml at 1.x -->
### What's Changed

#### Other

* chore: keep dev-only files out of the Composer dist archive by @webard in https://github.com/happenv-com/filament-presence/pull/18

**Full Changelog**: https://github.com/happenv-com/filament-presence/compare/v1.2.2...v1.2.3

## v1.2.2 - 2026-11-11

<!-- Release notes generated using configuration in .github/release.yml at 1.x -->
### What's Changed

#### Other

* fix: ship the Sinhala (si) translation Filament now ships by @webard in https://github.com/happenv-com/filament-presence/pull/17

**Full Changelog**: https://github.com/happenv-com/filament-presence/compare/v1.2.1...v1.2.2

## v1.2.1 - 2026-11-11

<!-- Release notes generated using configuration in .github/release.yml at 1.x -->
### What's Changed

#### Dependencies

* chore(deps): bump the github-actions group with 2 updates by @dependabot[bot] in https://github.com/happenv-com/filament-presence/pull/12
* chore(deps): bump zizmorcore/zizmor-action from 0.6.4 to 0.7.1 in the github-actions group by @dependabot[bot] in https://github.com/happenv-com/filament-presence/pull/13
* chore(deps): bump the github-actions group with 2 updates by @dependabot[bot] in https://github.com/happenv-com/filament-presence/pull/14
* chore(deps): bump the github-actions group with 2 updates by @dependabot[bot] in https://github.com/happenv-com/filament-presence/pull/15

#### Other

* ci: run Copilot code review on GitHub-hosted runners by @webard in https://github.com/happenv-com/filament-presence/pull/10
* chore: configure Laravel Moat by @webard in https://github.com/happenv-com/filament-presence/pull/11
* docs: ship a Laravel Boost skill by @webard in https://github.com/happenv-com/filament-presence/pull/16

**Full Changelog**: https://github.com/happenv-com/filament-presence/compare/v1.2.0...v1.2.1

## v1.2.0 - 2026-10-10

### Ukrywanie wskaźnika dla wybranych sesji

`FilamentPresencePlugin::hideWhen(Closure)` — gdy warunek jest prawdziwy, wskaźnik się nie renderuje: sesja nie dołącza do kanału i nie loguje wizyty. Przydatne np. dla operatora supportu działającego w imieniu użytkownika.

```php
$panel->plugin(FilamentPresencePlugin::make()->hideWhen(fn (): bool => $impersonating));





```
Ukrywa tylko klienta — trasy logujące i autoryzację kanału trzeba odmówić po stronie aplikacji (README). Bez zmian łamiących: domyślnie widoczny.

**Full Changelog**: https://github.com/happenv-com/filament-presence/compare/v1.1.2...v1.2.0

## v1.1.2 - 2026-09-24

<!-- Release notes generated using configuration in .github/release.yml at 1.x -->
### What's Changed

#### Other

* ci: adopt the Happenv package standard by @webard in https://github.com/happenv-com/filament-presence/pull/3
* feat: translate the indicator into every language Filament ships by @webard in https://github.com/happenv-com/filament-presence/pull/4
* fix: share location and status once subscribed, and on request by @webard in https://github.com/happenv-com/filament-presence/pull/5
* fix: theme the tooltip like Filament's own by @webard in https://github.com/happenv-com/filament-presence/pull/6
* fix: centre the avatar strip on the page heading by @webard in https://github.com/happenv-com/filament-presence/pull/7

**Full Changelog**: https://github.com/happenv-com/filament-presence/compare/v1.1.1...v1.1.2

## v1.1.1 - 2026-08-21

## What's Changed

* fix: podtytuł strony wraca pod tytuł, zamiast siadać obok niego by @gorny-dev in https://github.com/happenv-com/filament-presence/pull/2

## New Contributors

* @gorny-dev made their first contribution in https://github.com/happenv-com/filament-presence/pull/2

**Full Changelog**: https://github.com/happenv-com/filament-presence/compare/v1.1.0...v1.1.1

## v1.1.0 - 2026-07-26

## Zatrzymanie pętli presence po wygaśnięciu sesji (#1)

Trasy `enter`/`heartbeat`/`leave` siedzą za middleware `auth`. Po wygaśnięciu sesji odpowiadały **401** (gość) albo **419** (nieświeży CSRF) i ciałem HTML przekierowania — w kółko, bo nic nie zatrzymywało `heartbeatTimer`. Karta zostawiona otwarta waliła w endpoint co `heartbeat_interval` aż do zamknięcia.

`post()` sprawdza teraz status odpowiedzi i przy werdykcie uwierzytelnienia kończy sesję: gasi timer, wychodzi z kanału, emituje na `window` zdarzenie `filament-presence:session-expired`, a domyślnie przeładowuje kartę — ląduje na ekranie logowania zamiast siedzieć na stronie, której każde żądanie i tak pada.

Odrzucony `fetch` (chwilowy brak sieci) świadomie **nie** kończy sesji — zostaje w `.catch()`.

### Nowa opcja konfiguracji

```php
// config/filament-presence.php
'reload_on_session_expiry' => true, // domyślnie






```
Hosty obsługujące wygaśnięcie po swojemu ustawiają `false` — pętla i tak się zatrzymuje, a zdarzenie i tak leci.

**MINOR, nie PATCH**: dochodzi klucz konfiguracji, nowe zdarzenie na `window` i zmiana zachowania runtime (przeładowanie). Wstecznie kompatybilne, `^1.0` łapie bez zmian.
