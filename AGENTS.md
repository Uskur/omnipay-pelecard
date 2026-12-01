# AGENTS.md

## Compatibility

- The `2.x` line supports PHP 8.1 and later with Omnipay 3.
- Keep Composer's platform PHP version at `8.1.0` so the committed lock file is
  installable on the oldest supported runtime.
- Keep development tools compatible with PHP 8.1. PHPUnit 10.5 is the current
  compatible test line; PHPUnit 11 requires PHP 8.2.

## Pelecard Response Semantics

- Keep browser landing parameters separate from API lookup responses. Browser
  returns use `PelecardStatusCode` and `PelecardTransactionId`, while
  `GetTransaction` returns `StatusCode` and a nested `ResultData` object.
- `StatusCode === '000'` means the Pelecard API request succeeded; payment
  success must still be verified with `ValidateByUniqueKey`.
- Do not interpret every non-success status as a customer cancellation.
  Provider declines, lookup failures, and transport failures must remain failed
  or unresolved so merchants can retry safely.
- Customer cancellation is signaled by the browser redirect to the configured
  `CancelURL`. Applications must handle that URL as a distinct, trusted return
  path; the status response alone does not prove cancellation.
- Map Omnipay's `notifyUrl` to both Pelecard server-side feedback URLs. Treat
  those callbacks as notifications and re-fetch and validate provider state
  before mutating an order.
- Preserve the `errorUrl` fallback to `returnUrl` for existing integrations.

## Release Preparation

- Update `CHANGELOG.md` for every tagged version.
- Run `composer validate --strict`, `composer check-platform-reqs --lock`,
  `git diff --check`, and the full test suite on PHP 8.1 through 8.4.
- Do not tag or create a GitHub Release until the complete GitHub Actions matrix
  is green.
- A pushed Git tag does not create a GitHub Release. Create the Release as a
  separate step after CI succeeds.
- Do not rewrite a published tag. Prepare a new patch version instead.
