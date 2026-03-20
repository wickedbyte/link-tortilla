# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [3.0.0] - 2026-03-19 (Project Forked)

Forked from [phoneburner/link-tortilla](https://github.com/phoneburner/link-tortilla).

> This project is an independently maintained fork of [phoneburner/link-tortilla](https://github.com/phoneburner/link-tortilla), originally
> released under the MIT license, by the original project authors. This fork is neither affiliated with nor endorsed by
> PhoneBurner.

This is a major release that includes significant changes to the project structure and development environment, as well
as updates to the project's dependencies and configuration. The most significant user-facing change is the renaming of
the organization namespace from `PhoneBurner` to `WickedByte`, which will need to be updated in any code that depends on
this project.

### Changed

- Renamed organization namespace from `PhoneBurner` to `WickedByte`
- Standardized test namespace to `WickedByte\Tests\LinkTortilla` and renamed `tests/Fixtures/` to `tests/Fixture/`
- Updated composer package name from `phoneburner/link-tortilla` to `wickedbyte/link-tortilla`
- Updated default PHP version in Docker configuration to 8.5
- Renamed `docker-compose.yml` to `compose.yml`
- Replaced `phoneburner/coding-standard` with `wickedbyte/coding-standard`
- Updated development dependencies to latest versions
- Updated GitHub Actions to run on PHP version matrix (8.2, 8.3, 8.4, 8.5)
- Updated CONTRIBUTING.md and SECURITY.md files
- Replaced `salt-lite` Docker image naming with project-specific names
- Fixed Dockerfile nested heredoc to use distinct delimiters
- Added `sharing=locked` to Dockerfile apt-get cache mount
- Installed PHP `zip` extension in Dockerfile
- Changed `XDEBUG_MODE` default from `debug` to `off` in `.env.dist`
- Improved CI workflow security (use env vars in sed, add Docker Buildx)

### Added

- Added WickedByte copyright to LICENSE file
- Added fork notice to README.md
- Added `homepage` and `prefer-stable` to composer.json
- Added CODE_OF_CONDUCT.md (Contributor Covenant 3.0)
- Added test for `Link::make()` with null rel argument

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

[Unreleased]: https://github.com/wickedbyte/link-tortilla/compare/v3.0.0...HEAD
[3.0.0]: https://github.com/wickedbyte/link-tortilla/compare/v1.0.1...v3.0.0
[1.0.1]: https://github.com/wickedbyte/link-tortilla/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/wickedbyte/link-tortilla/releases/tag/v1.0.0
