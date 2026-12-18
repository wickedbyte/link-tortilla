# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [3.0.1] - 2026-12-18

### Added

- Support for PHP 8.6

## [3.0.0] - 2026-03-19 (Project Forked)

Forked from [phoneburner/link-tortilla](https://github.com/phoneburner/link-tortilla).

> This project is an independently maintained fork of [phoneburner/link-tortilla](https://github.com/phoneburner/link-tortilla), originally
> released under the MIT license, by the original project authors. This fork is neither affiliated with nor endorsed by
> PhoneBurner.

This is a major release that includes significant changes to the project structure and development environment, as well
as updates to the project's dependencies and configuration. The most significant user-facing change is the renaming of
the organization namespace from `PhoneBurner` to `WickedByte`, which will need to be updated in any code that depends on
this project.

### Fixed

- `LinkWrapper` now throws `UnexpectedValueException` when accessed before `setWrapped()` is called, instead of a PHP
  uninitialized property `Error`

### Changed

- **Breaking:** Renamed organization namespace from `PhoneBurner\LinkTortilla` to `WickedByte\LinkTortilla`
- **Breaking:** Updated composer package name from `phoneburner/link-tortilla` to `wickedbyte/link-tortilla`
- **Dev:** Standardized test namespace to `WickedByte\Tests\LinkTortilla`, renamed `tests/Fixtures/` to `tests/Fixture/`
- **Dev:** Replaced `phoneburner/coding-standard` with `wickedbyte/coding-standard`
- **Dev:** Updated all development dependencies to latest versions
- **Dev:** Updated GitHub Actions to run on PHP version matrix (8.2, 8.3, 8.4, 8.5)
- **Dev:** Updated default Docker PHP version to 8.5, renamed `docker-compose.yml` to `compose.yml`
- **Dev:** Various Dockerfile improvements (heredoc delimiters, apt cache locking, zip extension)
- **Dev:** Made `GITHUB_TOKEN` optional (only needed for API rate-limit relief)

### Added

- Added WickedByte copyright to LICENSE file
- **Dev:** Added `homepage` and `prefer-stable` to composer.json
- **Dev:** Added CODE_OF_CONDUCT.md, updated CONTRIBUTING.md and SECURITY.md

## [1.0.1] - 2025-11-13

### Added

- Add explicit support for PHP 8.5 in composer.json constraints.
- [Development Docker Image] Add `PHP_VERSION` and `WITH_XDEBUG` environment variables and build args to make Docker image more flexible.

### Changed

- Remove composer.json repository override for 'phoneburner/php-coding-standard' (as it is now available on Packagist)
- [Development Docker Image] Switch from PECL to PIE for installing PHP extensions.
- [Development Docker Image] Optional Xdebug extension is no longer installed by default.
- [Development Docker Image] Install git, fixing Composer root-version warning message.

### Fixed

- Fix whitespace issues in .gitattributes

## [1.0.0] - 2025-07-29

### Added

- Initial Project Release.

[Unreleased]: https://github.com/wickedbyte/link-tortilla/compare/v3.0.1...HEAD
[3.0.1]: https://github.com/wickedbyte/link-tortilla/compare/v3.0.0...v3.0.1
[3.0.0]: https://github.com/wickedbyte/link-tortilla/compare/v1.0.1...v3.0.0
[1.0.1]: https://github.com/wickedbyte/link-tortilla/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/wickedbyte/link-tortilla/releases/tag/v1.0.0
