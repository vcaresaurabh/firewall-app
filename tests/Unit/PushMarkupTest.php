<?php

namespace Tests\Unit;

use App\Support\PushMarkup;
use PHPUnit\Framework\TestCase;

class PushMarkupTest extends TestCase
{
    public function test_inline_markers(): void
    {
        $html = PushMarkup::render('**b** *i* ==h== [green]ok[/green] [site](https://wwwebtech.in)');
        $this->assertSame(
            '<p><strong>b</strong> <em>i</em> <mark>h</mark> <span class="pm-c-green">ok</span> '
            .'<a href="https://wwwebtech.in" target="_blank" rel="noopener noreferrer">site</a></p>',
            $html
        );
    }

    public function test_blocks(): void
    {
        $html = PushMarkup::render("# Title\n\n- one\n- **two**\n\nline 1\nline 2");
        $this->assertSame("<h3>Title</h3>\n<ul><li>one</li><li><strong>two</strong></li></ul>\n<p>line 1<br>line 2</p>", $html);
    }

    public function test_everything_is_escaped_and_only_http_links_work(): void
    {
        $html = PushMarkup::render('<img src=x onerror=alert(1)> [a](javascript:alert(1)) [b](https://x.test"onmouseover="alert(1))');
        $this->assertStringNotContainsString('<img', $html);
        $this->assertStringNotContainsString('href="javascript', $html);
        $this->assertStringNotContainsString('" onmouseover', $html);
        $this->assertStringNotContainsString('"onmouseover', $html);
        $this->assertStringContainsString('&lt;img', $html);
    }

    public function test_unknown_colors_are_left_as_text(): void
    {
        $this->assertSame('<p>[pink]x[/pink]</p>', PushMarkup::render('[pink]x[/pink]'));
    }

    public function test_plain(): void
    {
        $this->assertSame('Hi there x l', PushMarkup::plain('**Hi** ==there== [red]x[/red] [l](https://a.b)'));
        $this->assertSame('', PushMarkup::render('   '));
    }
}
