<?php

class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $enctype;

    public function __construct($action = "", $submit = "Submit Form", $enctype = "")
    {
        $this->action = $action;
        $this->submit = $submit;
        $this->enctype = $enctype;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $default = null)
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "file", "hidden"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => (bool)$required,
            "default" => $default
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        $enctypeAttr = $this->enctype !== "" ? ' enctype="' . $this->e($this->enctype) . '"' : "";
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enctypeAttr . '>';

        // Render input hidden di luar tabel agar layout tetap rapi
        foreach ($this->fields as $field) {
            if ($field["type"] === "hidden") {
                $val = $field["default"] !== null ? $this->e($field["default"]) : "";
                echo '<input type="hidden" name="' . $this->e($field["name"]) . '" value="' . $val . '">';
            }
        }

        echo '<table>';

        foreach ($this->fields as $field) {
            if ($field["type"] === "hidden") {
                continue;
            }

            $name = $this->e($field["name"]);
            $req = $field["required"] ? " required" : "";
            $default = $field["default"];

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    $val = $default !== null ? $this->e($default) : "";
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>' . $val . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ($default !== null && (string)$v === (string)$default) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ($default !== null && (string)$v === (string)$default) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . $req . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $defaultArr = is_array($default) ? array_map('strval', $default) : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, $defaultArr, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    $val = $default !== null ? ' value="' . $this->e($default) . '"' : "";
                    echo '<input type="date" name="' . $name . '"' . $val . $req . '>';
                    break;

                case "file":
                    echo '<input type="file" name="' . $name . '"' . $req . '>';
                    break;

                default:
                    $val = $default !== null ? ' value="' . $this->e($default) . '"' : "";
                    echo '<input type="text" name="' . $name . '"' . $val . $req . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2" class="submit"><button type="submit" name="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>