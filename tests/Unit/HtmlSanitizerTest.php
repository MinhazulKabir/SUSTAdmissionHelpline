<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_it_preserves_safe_html_and_bengali_text(): void
    {
        $input = '<p><strong>সাস্ট</strong> হেল্পডেস্ক — <a href="https://www.sust.edu" target="_blank">Website</a></p><ul><li>Campus Gate</li></ul>';

        $clean = HtmlSanitizer::toSafeHtml($input);

        $this->assertStringContainsString('<strong>সাস্ট</strong>', $clean);
        $this->assertStringContainsString('href="https://www.sust.edu"', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
        $this->assertStringContainsString('<ul><li>Campus Gate</li></ul>', $clean);
    }

    public function test_it_strips_xss_vectors_and_unsafe_links(): void
    {
        $input = '<p onclick="alert(1)">Hello</p><script>alert("xss")</script><iframe src="https://evil.test"></iframe><a href="javascript:alert(1)">Click</a>';

        $clean = HtmlSanitizer::toSafeHtml($input);

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('<iframe', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('<p>Hello</p>', $clean);
        $this->assertStringContainsString('<a>Click</a>', $clean);
    }

    public function test_it_escapes_and_formats_plain_text(): void
    {
        $clean = HtmlSanitizer::toSafeHtml("Line 1 & 5 < 10\nLine 2");

        $this->assertSame("Line 1 &amp; 5 &lt; 10<br>\nLine 2", $clean);
    }

    public function test_it_unwraps_unknown_benign_tags_safely(): void
    {
        $clean = HtmlSanitizer::toSafeHtml('<font color="red">Safe text</font>');

        $this->assertSame('Safe text', $clean);
    }
}
