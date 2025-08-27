<?php

namespace App\View\Components;

use Illuminate\View\Component;

class InputField extends Component
{
    public $name;
    public $label;
    public $type;
    public $placeholder;
    public $cols;
    public $required;
    public $options;
    public $extraClass;
    public $extraId;
    public $value;
    public $inline;
    public $rows;
    public $preview;
    public $error; 

    public function __construct(
        $name,
        $label,
        $type = 'text',
        $placeholder = null,
        $cols = 'col-md-12',
        $rows = '6',
        $required = false,
        $options = [],
        $extraClass = '',
        $extraId = '',
        $value = null,
        $inline = false,
        $preview = false,
        $error = null 
    ) {
        $this->name = $name;
        $this->label = $label;
        $this->type = $type;
        $this->placeholder = $placeholder;
        $this->cols = $cols;
        $this->required = $required;
        $this->options = $options;
        $this->extraClass = $extraClass;
        $this->extraId = $extraId;
        $this->value = $value;
        $this->inline = $inline;
        $this->rows = $rows;
        $this->preview = $preview;
        $this->error = $error;
    }

    public function render()
    {
        return view('components.input-field');
    }
}