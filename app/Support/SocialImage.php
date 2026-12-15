<?php

declare(strict_types=1);

namespace App\Support;

/** Resolves offline-generated social cards; never falls back to a small logo. */
final class SocialImage
{
    /** @return array{url: string, path: string, alt: string, width: int, height: int, type: string} */
    public static function resolve(string $requestPath, string $explicit = '', string $title = ''): array
    {
        $manifestPath = public_path('assets/og/manifest.json');
        $manifest = is_file($manifestPath)
            ? json_decode((string) file_get_contents($manifestPath), true) ?? []
            : [];
        $path = '/'.trim($requestPath, '/');
        $generated = $manifest[$path] ?? [];
        $group = match (true) {
            str_starts_with($path, '/gratis-planten/') => 'gratis-planten',
            str_starts_with($path, '/stektips/') => 'stektips',
            str_starts_with($path, '/organisaties/') => 'organisaties',
            default => null,
        };
        $candidates = [trim($explicit), $generated['path'] ?? '', $group ? '/assets/og/'.$group.'.jpg' : '', '/assets/og/standaard.jpg'];
        foreach ($candidates as $candidate) {
            if ($candidate === '') {
                continue;
            }
            $external = (bool) preg_match('#^https://[^/]+/#i', $candidate);
            $local = str_starts_with($candidate, '/') && ! str_contains($candidate, '..')
                && is_file(public_path(ltrim($candidate, '/')));
            if (! $external && ! $local) {
                continue;
            }
            $size = $local ? getimagesize(public_path(ltrim($candidate, '/'))) : false;
            // Small icons are not suitable social images, including explicit overrides.
            if ($local && (! $size || $size[0] < 600 || $size[1] < 315)) {
                continue;
            }
            $root = preg_replace('#^http://#i', 'https://', CanonicalUrl::root());
            if (! preg_match('#^https://#i', $root)) {
                $root = 'https://gratisplanten.nl';
            }

            return [
                'url' => $external ? $candidate : rtrim($root, '/').$candidate,
                'path' => $candidate,
                'alt' => $candidate === ($generated['path'] ?? null) ? $generated['alt'] : ($title ?: 'Gratis planten, stekjes en zaden delen'),
                'width' => $size ? $size[0] : 1200,
                'height' => $size ? $size[1] : 630,
                'type' => $size ? $size['mime'] : (str_ends_with(strtolower($candidate), '.png') ? 'image/png' : 'image/jpeg'),
            ];
        }
        throw new \RuntimeException('Groot standaard OG-beeld ontbreekt; genereer scripts/og-images.py.');
    }

    /** Add images to the page's own schema entities, not unrelated nested citations or list items. */
    public static function schema(array $schema, string $image): array
    {
        if (isset($schema['@graph']) && is_array($schema['@graph'])) {
            $schema['@graph'] = array_map(fn (array $node): array => self::schema($node, $image), $schema['@graph']);
        }
        $types = (array) ($schema['@type'] ?? []);
        if (array_intersect($types, ['Article', 'HowTo', 'Organization', 'LocalBusiness', 'WebSite', 'WebPage', 'CollectionPage', 'AboutPage', 'ContactPage'])) {
            $schema['image'] = $image;
        }

        return $schema;
    }
}
