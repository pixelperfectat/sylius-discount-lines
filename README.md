# pixelperfectat/sylius-discount-lines

One line per discount in the Sylius cart and checkout totals

Layout: `src/Contract` (interfaces only), `src/Model` (value objects), `src/Exception`,
`src/Adapter/<Provider>`. Vocabulary: `GLOSSARY.md`. Decisions: `docs/adr/`.

## Develop

```
composer install
composer check                        # every gate, the same as CI
vendor/bin/phpunit --testsuite live   # opt-in tests against a real sandbox, if the package has any
```
