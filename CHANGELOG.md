# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## 3.0.0 - 2026-03-19 (Forked from PhoneBurner/Link Tortilla)

### Changed

- Renamed organization namespace from `PhoneBurner` to `WickedByte`
- Updated composer package name from `phoneburner/link-tortilla` to `wickedbyte/link-tortilla`
- Updated default PHP version in Docker configuration to 8.5
- Renamed `docker-compose.yml` to `compose.yml`
- Replaced `phoneburner/coding-standard` with `wickedbyte/coding-standard`
- Updated development dependencies to latest versions
- Updated GitHub Actions to run on PHP version matrix (8.2, 8.3, 8.4, 8.5)

### Added

- Added WickedByte copyright to LICENSE file
- Added fork notice to README.md
- Added new CONTRIBUTING.md and SECURITY.md files

## 1.0.1 - 2025-11-13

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

## 1.0.0 - 2025-07-29

### Added

- Initial Project Release.
