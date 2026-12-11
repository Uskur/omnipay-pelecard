# Changelog

All notable changes to `uskur/omnipay-pelecard` will be documented in this file.

## 2.0.3 - 2026-12-11

### Fixed
- Exposed Pelecard API status and error codes through Omnipay's `getCode()` so
  checkout failures can be diagnosed from gateway responses.
- Restored Scrutinizer builds with the Bionic image and the project's locked
  PHP_CodeSniffer version.

## 2.0.2 - 2026-12-01

### Added
- Documented Pelecard's redirect-based customer cancellation semantics and
  added regression coverage for return and cancellation URL mapping.
- Added a distinct `errorUrl` for refused-payment browser returns while keeping
  `returnUrl` as the backward-compatible fallback.
- Added support for GBP payments using Pelecard currency code `826`.

### Fixed
- Restored PHP 8.1-compatible development dependency resolution so the test
  suite can run across every supported PHP version.
- Mapped Omnipay's `notifyUrl` to Pelecard's successful and failed server-side
  feedback URLs.

## 2.0.1 - 2026-12-01

### Fixed
- Reported provider declines as failed payments instead of customer
  cancellations, keeping declined orders available for another payment attempt.

## 2.0.0 - 2026-10-09

### Added
- Added regression coverage for iframe purchases, currencies, test credentials,
  status requests, and transaction-reference parsing.
- Documented production, test-mode, status, and callback usage.

### Deprecated
- Nothing

### Changed
- Raised the minimum runtime to PHP 8.1 and migrated from Omnipay 2 to
  Omnipay 3. This is the breaking compatibility boundary from the 1.x series.

### Fixed
- Restored `purchase()` support for the iframe gateway.
- Replaced obsolete hard-coded test credentials with configurable parameters.
- Restored support for the ISO `ILS` currency code.
- Preserved ISO currency values while Omnipay calculates payment amounts.
- Restored transaction references returned in Pelecard result data.
- Preserved request transaction references when failed status responses omit them.
- Added support for Pelecard callback transaction-reference fields.
- Restored the per-payment `QAResultStatus` parameter for test accounts.
- Returned gateway error messages safely when initialization fails.
- Removed the hard-coded successful QA result from status requests.

### Removed
- Nothing

### Security
- Nothing
