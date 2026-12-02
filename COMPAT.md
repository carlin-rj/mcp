# Laravel 8–11 & PHP 8.1+ Compatibility Fork (`carlin-rj/mcp`)

This branch (`compat/laravel-8-11`) adapts `laravel/mcp` (`v1.3.x`) to support **PHP 8.1+** and **Laravel 8.77+, 9.x, 10.x, 11.x**, while remaining compatible with **Laravel 12.x–13.x**.

It pairs directly with [`carlin-rj/ai`](https://github.com/carlin-rj/ai/tree/compat/laravel-8-11) (`compat/laravel-8-11`) and also works standalone without `laravel/ai`.

## Installation via Composer VCS

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/carlin-rj/mcp.git"
        }
    ],
    "require": {
        "laravel/mcp": "dev-compat/laravel-8-11"
    }
}
```

## Compatibility Layer Summary

- **PHP 8.1 syntax fixes**: replaced `fn (): never => throw ...` arrow closures in `CallTool` and `ResolvesPrompts` with standard closures (zero `readonly class` or `#[Override]` blockers in `src/`).
- **Symfony 5 / Laravel 8 Console support**: added explicit `$name` and `$description` properties on all 8 Artisan commands alongside `#[AsCommand]`, plus `InteractsWithCompatOutput` guarding `$this->components` and `Command::fail()` on Laravel 8.
- **Lazy Illuminate Polyfills (`compat/`)**:
  - `compat/autoload.php`: non-prepended lazy loader for `Illuminate\Contracts\JsonSchema\*`, `Illuminate\JsonSchema\*` (using the same `$usingCompatJsonSchema` guard as `laravel/ai` so both coexist cleanly), `Illuminate\Support\Traits\InteractsWithData`, `Illuminate\Support\Uri`, plus `array_any`/`array_all`/`json_validate`.
  - `compat/CompatBootstrapper.php`: conditionally registers `Arr::{join,map,mapWithKeys,some,every,from}`, `Str::{chopStart,chopEnd,squish,isUrl}`, `Stringable::value()`, `PendingRequest::{throw,withQueryParameters}`, and the `'list'` validation rule on L8–L10.
