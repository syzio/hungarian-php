# Changelog

## [1.2.1](https://github.com/syzio/hungarian-php/compare/1.2.0...1.2.1) (2026-11-29)

### Bug Fixes

* **ci:** run release-it in ci mode ([7a13c1b](https://github.com/syzio/hungarian-php/commit/7a13c1be05ea512741a67f865a6e276243a304ff))

## [1.2.0](https://github.com/syzio/hungarian-php/compare/1.1.2...1.2.0) (2026-11-29)

### Features

* support PHP 8.6 ([e68ef17](https://github.com/syzio/hungarian-php/commit/e68ef17c3190273963204a8ed71d9212a9e1f906))

### Bug Fixes

* **ci:** split lint and test jobs, add lowest deps and coverage job ([106911a](https://github.com/syzio/hungarian-php/commit/106911a94d5d261b1988d87f10df0785e738729e))
* **tests:** rewrite suite with datasets and brute-force check ([13b7ea8](https://github.com/syzio/hungarian-php/commit/13b7ea897dcc18fcbb0d9e5c759fa913ed4f10c4))

## [1.1.2](https://github.com/syzio/hungarian-php/compare/1.1.1...1.1.2) (2026-08-07)

### Bug Fixes

* restore php 8.3 tests ([d151605](https://github.com/syzio/hungarian-php/commit/d1516053b12c49a1ef04395d5f95e8d60fda8e73))

## [1.1.1](https://github.com/syzio/hungarian-php/compare/1.1.0...1.1.1) (2026-08-07)

## [1.1.0](https://github.com/syzio/hungarian-php/compare/1.0.2...1.1.0) (2026-08-07)

### Features

* add Mode enum, deprecate Hungarian::MODE_* string constants ([95da1ce](https://github.com/syzio/hungarian-php/commit/95da1cedbb08998b41ab6ae943da8773dadca0c3))
* reject NaN and -INF matrix values ([9cdb176](https://github.com/syzio/hungarian-php/commit/9cdb17683ea0d51710ddfc3cd76ac0ca65653ad0))

### Bug Fixes

* negate before sanitizing so INF cells stay forbidden under maximize ([84f0bd1](https://github.com/syzio/hungarian-php/commit/84f0bd13d92bd70f73721f586e3761fb70c1e23e))

## [1.0.2](https://github.com/syzio/hungarian-php/compare/1.0.1...1.0.2) (2026-02-07)

### Bug Fixes

* better mode exception ([e68a2d8](https://github.com/syzio/hungarian-php/commit/e68a2d81b5939bf2d19afa432bfbd6b46f76259b))
* void return in tests ([cac7bc6](https://github.com/syzio/hungarian-php/commit/cac7bc697911f21b1f7e4b6f3504e2168f2634f7))

## [1.0.1](https://github.com/syzio/hungarian-php/compare/1.0.0...1.0.1) (2026-02-07)

### Bug Fixes

* blank line ([18a6873](https://github.com/syzio/hungarian-php/commit/18a6873b48f6139541c918afb26bc4eda82eb316))
* consistency in throw - 1 line ([286dcc8](https://github.com/syzio/hungarian-php/commit/286dcc806c7ebf63b9aeb436ce155dc2ccdede8e))
* gh workflow, scripts names ([972679d](https://github.com/syzio/hungarian-php/commit/972679db30e3d942fb08353e83070a6d6d9bf653))
* new pipe parentheses ([587954f](https://github.com/syzio/hungarian-php/commit/587954ff25d018bc51a3921c1645c82c8202f3fc))
* typed arguments, return ([a8df4e1](https://github.com/syzio/hungarian-php/commit/a8df4e15886b22b98cae3fc6d58ae19643756f7e))

## 1.0.0 (2026-02-06)

### Features

* implement Kuhn-Munkres solver with validation and tests ([5341fa2](https://github.com/syzio/hungarian-php/commit/5341fa27877b80130fe399b56c1f682c138cc794))
* intial repo ([4df3df6](https://github.com/syzio/hungarian-php/commit/4df3df64cd22b33b152aa8f47dd2fad6d8812a27))
* make Result countable, iterable, JSON-serializable, and stringable ([4b1ee0f](https://github.com/syzio/hungarian-php/commit/4b1ee0f45a72a100d40a1a4bc80ac03a99a5a9de))
