<!--
Thank you for contributing to Secret Republic V3! The contributing guide covers the setup and the guidelines.
https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v3/development/contributing/
-->

## What this changes

<!-- Describe the change and why it is needed. Link the issue if there is one, for example "Fixes #12". -->

## How it was tested

<!-- List the commands you ran and the pages or missions you tried, and say if you used MySQL, SQLite or both. -->

## Screenshots

<!-- Add before and after screenshots if a page looks different, or delete this section. -->

## Checklist

Tick what you have done and delete the lines that do not apply to your change.

- [ ] `./test.sh` passes, which runs the lint and the unit tests.
- [ ] `tests/smoke.sh` passes against a fresh container, for changes to setup, Docker or pages.
- [ ] New routes are covered in `tests/smoke.sh`.
- [ ] Changes to `includes/install/DB.sql` work on both MySQL and SQLite.
- [ ] The docs in `docs/src/content/docs/` describe the new behavior or configuration.
