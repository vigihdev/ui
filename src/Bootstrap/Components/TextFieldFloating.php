<?php

declare(strict_types=1);

namespace Vigihdev\Ui\Bootstrap\Components;

use Vigihdev\Ui\Contracts\Renderable;
use Yiisoft\Html\Html;

final class TextFieldFloating implements Renderable
{

    public function __construct(
        private readonly string $icon,
        private readonly string $label,
        private readonly string $textInput,
        private readonly array $options = []
    ) {}

    public function render(): string
    {

        $options = [];
        return implode('', [
            Html::openTag('div', ['class' => 'input-group input-group-outline input-group-icon']),
            $this->renderPrependGroup(),
            $this->renderFormGroup(),
            Html::closeTag('div'),
        ]);
    }

    public function __toString(): string
    {
        return $this->render();
    }

    private function renderFormGroup(): string
    {
        $floatingLabel = 'textfield-floating-label';

        return implode('', [
            Html::openTag('div', ['class' => "form-group textfield textfield-warning textfield-outline {$floatingLabel}"]),
            Html::openTag('div', ['class' => 'textfield-outline-wrapper']),
            $this->renderLabelWrapper(),
            $this->textInput,
            Html::closeTag('div'),
            Html::closeTag('div'),
        ]);
    }


    /**
     *
     * @return string
     */
    private function renderLabelWrapper(): string
    {
        return implode('', [
            Html::openTag('div', ['class' => 'textfield-label-wrapper']),
            Html::tag('div', '', ['class' => 'textfield-outline-left']),
            Html::openTag('div', ['class' => 'textfield-outline-middle']),
            Html::tag('label', $this->label, ['class' => 'control-label', 'for' => null])->render(),
            Html::closeTag('div'),
            Html::tag('div', '', ['class' => 'textfield-outline-right']),
            Html::closeTag('div'),
        ]);
    }


    /**
     *
     * @return string
     */
    private function renderPrependGroup(): string
    {

        return implode('', [
            Html::openTag('div', ['class' => 'input-group-prepend']),
            Html::openTag('div', ['class' => 'input-group-text']),
            Html::span($this->icon, ['class' => 'material-icons-outlined']),
            Html::closeTag('div'),
            Html::closeTag('div')
        ]);
    }

    /**
     *
     * @return string
     */
    private function renderAppendGroup(): string
    {

        return implode('', [
            Html::openTag('div', ['class' => 'input-group-append']),
            Html::openTag('div', ['class' => 'input-group-text']),
            Html::span($this->icon, ['class' => 'material-icons-outlined']),
            Html::closeTag('div'),
            Html::closeTag('div')
        ]);
    }
}
