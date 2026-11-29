<?php

declare(strict_types=1);

namespace Juaniquillo\BackendDesignSystem\Components\Individual;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Juaniquillo\BackendComponents\Components\DefaultAttributeBag;
use Juaniquillo\BackendComponents\Components\DefaultContentsComponent;
use Juaniquillo\BackendComponents\Concerns\HasContent;
use Juaniquillo\BackendComponents\Concerns\IsBackendComponent;
use Juaniquillo\BaseBackendComponent\Concerns\IsThemeable;
use Juaniquillo\BaseBackendComponent\Contracts\AttributeBag;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\BaseBackendComponent\Contracts\ContentsComponent;
use Juaniquillo\BaseBackendComponent\Contracts\ThemeComponent;
use Juaniquillo\BaseBackendComponent\Contracts\ThemeManager;

/**
 * A native element the upstream enum does not ship, such as `dl`, `dt` and
 * `dd`.
 *
 * Upstream components resolve to Blade views under its namespace; rendering
 * the tag directly keeps real list semantics without shipping a second set
 * of component views or borrowing that namespace.
 */
final class Element implements BackendComponent, ContentsComponent, Htmlable, ThemeComponent
{
    use HasContent;
    use IsBackendComponent;
    use IsThemeable;

    public function __construct(
        private readonly string $tag,
        ThemeManager $themeManager,
    ) {
        if (preg_match('/^[a-z][a-z0-9]*$/', $tag) !== 1) {
            throw new InvalidArgumentException("The element tag '{$tag}' is not valid.");
        }

        $this->setThemeManager($themeManager);
    }

    public static function make(string $tag, ThemeManager $themeManager): self
    {
        return new self($tag, $themeManager);
    }

    public function toHtml(): string
    {
        $attributes = trim((string) new ComponentAttributeBag(
            $this->getAttributeBag()->getAttributes(),
        ));

        $contents = new DefaultContentsComponent($this->getContents());

        $open = $attributes === ''
            ? '<'.$this->tag.'>'
            : '<'.$this->tag.' '.$attributes.'>';

        return $open.$contents->toHtml().'</'.$this->tag.'>';
    }

    public function getAttributeBag(): AttributeBag
    {
        return new DefaultAttributeBag(
            attributes: $this->getAttributes(),
            content: new DefaultContentsComponent($this->getContents()),
            themes: $this->compileTheme(),
        );
    }

    public function getName(): string
    {
        return $this->tag;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->tag,
            'component' => self::class,
            'attributes' => $this->getAttributes(),
            'contents' => (new DefaultContentsComponent($this->getContents()))->toArray(),
            'theme' => [
                'manager' => $this->getThemeManager()::class,
                'themes' => $this->getThemes(),
                'path' => $this->getThemeManager()->getDefaultPath(),
                'realPath' => $this->getThemeManager()->getThemePath(),
            ],
        ];
    }
}
