<?php

namespace Illuminate\Support;

use Stringable;

class Uri implements Stringable
{
    public function __construct(protected string $uri = '') {}

    public static function of(string $uri = ''): static
    {
        return new static($uri);
    }

    /**
     * Specify the query string parameters for the URI.
     *
     * @param  array<string, mixed>  $query
     */
    public function withQuery(array $query, bool $merge = false): static
    {
        $fragment = '';
        $base = $this->uri;

        if (($hashPos = strpos($base, '#')) !== false) {
            $fragment = substr($base, $hashPos);
            $base = substr($base, 0, $hashPos);
        }

        $existing = [];

        if (($queryPos = strpos($base, '?')) !== false) {
            if ($merge) {
                parse_str(substr($base, $queryPos + 1), $existing);
            }

            $base = substr($base, 0, $queryPos);
        }

        $merged = $merge ? array_merge($existing, $query) : $query;
        $queryString = http_build_query($merged, '', '&', PHP_QUERY_RFC3986);

        return new static(
            $base.($queryString !== '' ? '?'.$queryString : '').$fragment,
        );
    }

    public function value(): string
    {
        return $this->uri;
    }

    public function __toString(): string
    {
        return $this->uri;
    }
}
