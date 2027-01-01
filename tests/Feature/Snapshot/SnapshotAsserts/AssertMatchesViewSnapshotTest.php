<?php

declare(strict_types=1);

namespace DejwCake\TestingKit\Tests\Feature\Snapshot\SnapshotAsserts;

use DejwCake\TestingKit\Snapshot\SnapshotAsserts;
use DejwCake\TestingKit\Tests\TestCase;

final class AssertMatchesViewSnapshotTest extends TestCase
{
    use SnapshotAsserts;

    public function testNormalisesUuidIdAndCsrfBeforeSnapshotting(): void
    {
        $html = <<<'HTML'
            <!DOCTYPE html>
            <html>
            <head>
                <title>Snapshot</title>
                <script src="http://localhost/build/assets/app-abc123.js"></script>
                <link rel="stylesheet" href="http://localhost/build/assets/app-abc123.css">
            </head>
            <body>
                <!-- a comment that should be stripped -->
                <div id="abc123def" data-id='{"id":"xyz789abc"}'>
                    <input type="hidden" name="_token" value="abcdefghijklmno">
                    <p>request id 9b7e7df0-3d80-4b85-9f12-7d1a1c5a6f01</p>
                    <a href="/things?id=zzz999">Link</a>
                </div>
                <script>{"id":"raw456abc"}</script>
            </body>
            </html>
            HTML;

        $this->assertMatchesViewSnapshot($html);
    }

    public function testNormalisesTheInertiaAssetVersionInBothEncodings(): void
    {
        $html = <<<'HTML'
            <!DOCTYPE html>
            <html>
            <head><title>Snapshot</title></head>
            <body>
                <div id="app" data-page="{&quot;component&quot;:&quot;Landing&quot;,&quot;url&quot;:&quot;/sk&quot;,&quot;version&quot;:&quot;1832e26064860ea342e89b2e109f3540&quot;}"></div>
                <script>{"component":"Landing","url":"/sk","version":"aefc9bfe8637605a3181af1d08479768"}</script>
            </body>
            </html>
            HTML;

        $this->assertMatchesViewSnapshot($html);
    }

    public function testNormalisesTheChecksumAndHtmlHashInBothEncodings(): void
    {
        $html = <<<'HTML'
            <!DOCTYPE html>
            <html>
            <head><title>Snapshot</title></head>
            <body>
                <div data-snapshot="{&quot;checksum&quot;:&quot;a1b2c3d4&quot;,&quot;htmlHash&quot;:&quot;e5f6a7b8&quot;}"></div>
                <script>{"checksum":"c9d0e1f2","htmlHash":"a3b4c5d6"}</script>
            </body>
            </html>
            HTML;

        $this->assertMatchesViewSnapshot($html);
    }

    public function testNormalisesTheCopyrightYearInBothEncodings(): void
    {
        $html = <<<'HTML'
            <!DOCTYPE html>
            <html>
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <title>Snapshot</title>
            </head>
            <body>
                <p>&copy; 2026 Entity</p>
                <p>© 2027 Character</p>
            </body>
            </html>
            HTML;

        $this->assertMatchesViewSnapshot($html);
    }
}
