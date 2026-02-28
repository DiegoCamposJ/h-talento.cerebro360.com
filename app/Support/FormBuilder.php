<?php

namespace App\Support;

class FormBuilder
{
    protected static $model = null;
    protected static $modelData = [];

    public static function model($model = null, $options = [])
    {
        static::$model = $model;

        // Convertir a array dependiendo del tipo de objeto
        if ($model === null) {
            static::$modelData = [];
        } elseif (is_array($model)) {
            static::$modelData = $model;
        } elseif (method_exists($model, 'toArray')) {
            // Modelo de Eloquent
            static::$modelData = $model->toArray();
        } elseif (is_object($model)) {
            // stdClass o cualquier otro objeto
            static::$modelData = (array) $model;
        } else {
            static::$modelData = [];
        }

        return static::open($options);
    }

    public static function open($options = [])
    {
        $method = $options['method'] ?? 'POST';
        $action = '';
        $files = isset($options['files']) && $options['files'] ? ' enctype="multipart/form-data"' : '';
        $class = isset($options['class']) ? ' class="' . $options['class'] . '"' : '';


        if (isset($options['route'])) {
            // Si route es un array, el primer elemento es el nombre y el resto son parámetros
            if (is_array($options['route'])) {
                $routeName = array_shift($options['route']);
                $routeParams = $options['route']; // Los elementos restantes son los parámetros
                $action = route($routeName, $routeParams);
            } else {
                $action = route($options['route']);
            }
        } elseif (isset($options['action'])) {
            // Si action es un array, el primer elemento es el controlador@método y el resto son parámetros
            if (is_array($options['action'])) {
                $controllerAction = array_shift($options['action']);
                $actionParams = $options['action']; // Los elementos restantes son los parámetros
                $action = action($controllerAction, $actionParams);
            } else {
                $action = action($options['action']);
            }
        } elseif (isset($options['url'])) {
            $action = $options['url'];
        }

        $html = '<form method="' . ($method === 'GET' ? 'GET' : 'POST') . '" action="' . $action . '"' . $class . $files . '>';

        if ($method !== 'GET') {
            $html .= csrf_field();
            if (!in_array($method, ['GET', 'POST'])) {
                $html .= method_field($method);
            }
        }

        return $html;
    }

    public static function close()
    {
        static::$model = null;
        static::$modelData = [];
        return '</form>';
    }

    public static function text($name, $value = null, $options = [])
    {
        $class = isset($options['class']) ? ' class="' . $options['class'] . '"' : '';
        $id = isset($options['id']) ? ' id="' . $options['id'] . '"' : '';
        $placeholder = isset($options['placeholder']) ? ' placeholder="' . $options['placeholder'] . '"' : '';

        // Obtener valor del modelo si está disponible
        $modelValue = isset(static::$modelData[$name]) ? static::$modelData[$name] : null;
        $finalValue = $value ?? old($name) ?? $modelValue ?? '';

        return '<input type="text" name="' . $name . '" value="' . htmlspecialchars($finalValue, ENT_QUOTES, 'UTF-8') . '"' . $class . $id . $placeholder . '>';
    }

    public static function email($name, $value = null, $options = [])
    {
        $class = isset($options['class']) ? ' class="' . $options['class'] . '"' : '';
        $modelValue = isset(static::$modelData[$name]) ? static::$modelData[$name] : null;
        $finalValue = $value ?? old($name) ?? $modelValue ?? '';
        return '<input type="email" name="' . $name . '" value="' . htmlspecialchars($finalValue, ENT_QUOTES, 'UTF-8') . '"' . $class . '>';
    }

    public static function password($name, $options = [])
    {
        $class = isset($options['class']) ? ' class="' . $options['class'] . '"' : '';
        return '<input type="password" name="' . $name . '"' . $class . '>';
    }

    public static function submit($text, $options = [])
    {
        $class = isset($options['class']) ? ' class="' . $options['class'] . '"' : ' class="btn btn-primary"';
        return '<button type="submit"' . $class . '>' . $text . '</button>';
    }

    public static function label($name, $text = null, $options = [])
    {
        $class = isset($options['class']) ? ' class="' . $options['class'] . '"' : '';
        return '<label for="' . $name . '"' . $class . '>' . ($text ?? ucfirst($name)) . '</label>';
    }

    public static function textarea($name, $value = null, $options = [])
    {
        $class = isset($options['class']) ? ' class="' . $options['class'] . '"' : '';
        $rows = isset($options['rows']) ? ' rows="' . $options['rows'] . '"' : '';
        $cols = isset($options['cols']) ? ' cols="' . $options['cols'] . '"' : '';

        $modelValue = isset(static::$modelData[$name]) ? static::$modelData[$name] : null;
        $finalValue = $value ?? old($name) ?? $modelValue ?? '';

        return '<textarea name="' . $name . '"' . $class . $rows . $cols . '>' . htmlspecialchars($finalValue, ENT_QUOTES, 'UTF-8') . '</textarea>';
    }

    public static function select($name, $options = [], $selected = null, $attributes = [])
    {
        $class = isset($attributes['class']) ? ' class="' . $attributes['class'] . '"' : '';
        $html = '<select name="' . $name . '"' . $class . '>';

        $modelValue = isset(static::$modelData[$name]) ? static::$modelData[$name] : null;
        $defaultSelected = $selected ?? old($name) ?? $modelValue;

        foreach ($options as $key => $value) {
            $isSelected = $key == $defaultSelected ? ' selected' : '';
            $html .= '<option value="' . htmlspecialchars($key, ENT_QUOTES, 'UTF-8') . '"' . $isSelected . '>' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '</option>';
        }

        $html .= '</select>';
        return $html;
    }

    public static function checkbox($name, $value = 1, $checked = false, $options = [])
    {
        $modelValue = isset(static::$modelData[$name]) ? static::$modelData[$name] : null;
        $isChecked = $checked || old($name) == $value || $modelValue == $value;
        $checkedAttr = $isChecked ? ' checked' : '';
        $class = isset($options['class']) ? ' class="' . $options['class'] . '"' : '';
        return '<input type="checkbox" name="' . $name . '" value="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"' . $checkedAttr . $class . '>';
    }

    public static function radio($name, $value = null, $checked = false, $options = [])
    {
        $checkedAttr = $checked ? ' checked' : '';
        $class = isset($options['class']) ? ' class="' . $options['class'] . '"' : '';
        return '<input type="radio" name="' . $name . '" value="' . $value . '"' . $checkedAttr . $class . '>';
    }

    public static function hidden($name, $value = null)
    {
        return '<input type="hidden" name="' . $name . '" value="' . ($value ?? '') . '">';
    }

    public static function file($name, $options = [])
    {
        $class = isset($options['class']) ? ' class="' . $options['class'] . '"' : '';
        return '<input type="file" name="' . $name . '"' . $class . '>';
    }

    public static function __callStatic($method, $parameters)
    {
        // Manejar llamadas no implementadas retornando string vacío para evitar errores
        return '';
    }
}
