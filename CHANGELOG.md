# Change history

## 1.0.6 - 2026-12-23

- Supported releases are Zen Cart 2.0.x, 2.1.x and 2.2.x. The omission of Zen Cart 1.5.8, 2.3.0 and 3.0.0 from v1.0.5 onward is intentional. Stores running v1.0.2 on those versions should not install this update.
- Add automated regression tests for customer searches, page navigation, language fallback, translated menu labels, registration IP, page markup and direct access alongside the existing selection tests.
- Credit the original v1.0.2 contribution below. Customer removal behavior is unchanged.

## 1.0.5 - 2026-12-23

- Use translated menu labels and supply missing English strings on both customer pages.
- Preserve punctuation and accented characters in searches and keep filters and sorting when changing pages.
- Fix the page count and allow Select this page to clear a 50-account selection on longer lists.
- Correct the registration IP heading, remove duplicate head elements and guard the admin entry point.
- Add the support thread and list individual supported Zen Cart 2.x releases in the manifest.

## 1.0.4 - 2026-12-22

Restore a missing Customers menu entry during admin startup. Allow Zen Cart 2.0 to process accounts without a usable address through its standard customer deletion routine.

## 1.0.3 - 2026-12-22

Rebuilt the customer removal tool from version 1.0.1. The account selection, order protection and confirmation logic are unchanged.

## 1.0.2

Contributed by [dbltoe in pull request #1](https://github.com/mprough/Bulk-Delete-Customers-for-Zen-Cart/pull/1).

Addressed language fallback, searches, pagination, large-page selection, the IP heading, duplicate head elements and direct page access. Version 1.0.3 restarted from 1.0.1.

## 1.0.1 - 2026-10-30

- Fixed a fatal error when opening Bulk customer removal by explicitly loading Zen Cart's currencies class before creating the currencies object.
- Added a controller bootstrap regression test so a missing core class load is caught before release.

## 1.0.0 - 2026-10-30

- First release with checkbox selection in the standard Customers list, including the unsearched view.
- Added a filtering page for reviewing potential spam registrations by name/email, registration IP, signup dates, order history and account clues.
- Added review and confirmation, order protection, optional review removal, a 50-account batch limit, one-use confirmation and admin activity records.
- Added encapsulated Plugin Manager installation, menu self-repair, profile permission checks, tests and documentation.
