<?php

declare(strict_types=1);

use CarmeloSantana\PathHelper\PathHelper;

test('trimTrailingSlash preserves unix root', function (): void {
    expect(PathHelper::trimTrailingSlash('/'))->toBe('/');
    expect(PathHelper::trimTrailingSlash('/tmp/example/'))->toBe('/tmp/example');
});

test('trimTrailingSlash preserves windows drive root', function (): void {
    expect(PathHelper::trimTrailingSlash('C:\\'))->toBe('C:\\');
    expect(PathHelper::trimTrailingSlash('C:\\Users\\foo\\'))->toBe('C:\\Users\\foo');
});

test('normalizeForComparison normalizes separators and drive casing', function (): void {
    expect(PathHelper::normalizeForComparison('C:\\Users\\Foo\\bar.txt'))->toBe('c:/Users/Foo/bar.txt');
    expect(PathHelper::normalizeForComparison('/tmp/example.txt'))->toBe('/tmp/example.txt');
});

test('isAbsolutePath detects unix and windows absolute paths', function (): void {
    expect(PathHelper::isAbsolutePath('/tmp/file.txt'))->toBeTrue();
    expect(PathHelper::isAbsolutePath('C:\\tmp\\file.txt'))->toBeTrue();
    expect(PathHelper::isAbsolutePath('C:/tmp/file.txt'))->toBeTrue();
    expect(PathHelper::isAbsolutePath('tmp/file.txt'))->toBeFalse();
});

test('isWithinBasePath matches same path or nested path', function (): void {
    expect(PathHelper::isWithinBasePath('/workspace', '/workspace'))->toBeTrue();
    expect(PathHelper::isWithinBasePath('/workspace/images/example.png', '/workspace'))->toBeTrue();
    expect(PathHelper::isWithinBasePath('C:\\workspace\\images\\example.png', 'C:\\workspace'))->toBeTrue();
    expect(PathHelper::isWithinBasePath('C:\\outside\\example.png', 'C:\\workspace'))->toBeFalse();
});

test('fileUrlToPath parses local unix file urls', function (): void {
    expect(PathHelper::fileUrlToPath('file:///tmp/example.png'))->toBe('/tmp/example.png');
    expect(PathHelper::fileUrlToPath('file://localhost/tmp/example.png'))->toBe('/tmp/example.png');
});

test('fileUrlToPath parses local windows file urls', function (): void {
    expect(PathHelper::fileUrlToPath('file:///C:/Users/Foo/image.png'))->toBe('c:/Users/Foo/image.png');
    expect(PathHelper::fileUrlToPath('file://C:\\Users\\Foo\\image.png'))->toBe('c:/Users/Foo/image.png');
});

test('fileUrlToPath rejects malformed or non local urls', function (): void {
    expect(PathHelper::fileUrlToPath(''))->toBeNull();
    expect(PathHelper::fileUrlToPath('https://example.com/file.txt'))->toBeNull();
    expect(PathHelper::fileUrlToPath('file://example.com/tmp/file.txt'))->toBeNull();
});