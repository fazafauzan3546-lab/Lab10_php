<?php

class Form
{
    private array $fields = [];
    private string $action;
    private string $submit;

    public function __construct(string $action = "", string $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField(
        string $name,
        string $label,
        string $type = "text",
        array $options = [],
        bool $required = false,
        mixed $default = ""
    ): void {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "required" => $required,
            "default"  => $default,
        ];
    }

    private function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm(): void
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $reqAttr = $field["required"] ? " required" : "";
            $default = $field["default"];

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $reqAttr . '>'
                        . $this->e($default)
                        . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $reqAttr . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$v === (string)$default) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>'
                            . $this->e($label)
                            . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$v === (string)$default) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name . '" value="'
                            . $this->e($v) . '"' . $checked . $reqAttr . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $defaults = is_array($default) ? array_map("strval", $default) : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, $defaults, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="'
                            . $this->e($v) . '"' . $checked . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $reqAttr . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($default) . '"' . $reqAttr . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($default) . '"' . $reqAttr . '>';
                    break;
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}