<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $default = "")
    {
        $allowed = ["text", "date", "textarea", "select", "radio", "checkbox", "password"];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => $required,
            "default" => $default
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table cellpadding="6">';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    $required = $field["required"] ? " required" : "";
                    $value = $this->e($field["default"]);
                    echo '<textarea name="' . $name . '" rows="4"' . $required . '>' . $value . '</textarea>';
                    break;

                case "select":
                    $required = $field["required"] ? " required" : "";
                    $default = $field["default"];
                    echo '<select name="' . $name . '"' . $required . '>';
                    foreach ($field["options"] as $value => $label) {
                        $selected = ($value == $default) ? " selected" : "";
                        echo '<option value="' . $this->e($value) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    $required = $field["required"] ? " required" : "";
                    $default = $field["default"];
                    foreach ($field["options"] as $value => $label) {
                        $checked = ($value == $default) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($value) . '"' . $required . $checked . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $required = $field["required"] ? " required" : "";
                    $default = (array) $field["default"];
                    foreach ($field["options"] as $value => $label) {
                        $checked = in_array($value, $default) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($value) . '"' . $required . $checked . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    $required = $field["required"] ? " required" : "";
                    echo '<input type="password" name="' . $name . '"' . $required . '>';
                    break;

                case "date":
                    $required = $field["required"] ? " required" : "";
                    $value = $this->e($field["default"]);
                    echo '<input type="date" name="' . $name . '" value="' . $value . '"' . $required . '>';
                    break;

                default:
                    $required = $field["required"] ? " required" : "";
                    $value = $this->e($field["default"]);
                    echo '<input type="text" name="' . $name . '" value="' . $value . '"' . $required . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
