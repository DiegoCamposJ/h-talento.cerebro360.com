<?php

namespace App\Support;

class HtmlBuilder
{
    public static function style($url, $attributes = [], $secure = null)
    {
        $defaults = ['media' => 'all', 'type' => 'text/css', 'rel' => 'stylesheet'];
        $attributes = array_merge($defaults, $attributes);

        $attributesString = '';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        return '<link href="' . asset($url) . '"' . $attributesString . '>';
    }

    public static function script($url, $attributes = [], $secure = null)
    {
        $attributesString = '';
        foreach ($attributes as $key => $value) {
            if (is_numeric($key)) {
                $attributesString .= ' ' . $value;
            } else {
                $attributesString .= ' ' . $key . '="' . $value . '"';
            }
        }

        return '<script src="' . asset($url) . '"' . $attributesString . '></script>';
    }

    public static function image($url, $alt = null, $attributes = [], $secure = null)
    {
        $alt = $alt ?? '';

        $attributesString = ' alt="' . $alt . '"';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        return '<img src="' . asset($url) . '"' . $attributesString . '>';
    }

    public static function link($url, $title = null, $attributes = [], $secure = null, $escape = true)
    {
        $title = $title ?? $url;

        if ($escape) {
            $title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        }

        $attributesString = '';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        return '<a href="' . $url . '"' . $attributesString . '>' . $title . '</a>';
    }

    public static function mailto($email, $title = null, $attributes = [], $escape = true)
    {
        $title = $title ?? $email;

        if ($escape) {
            $title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        }

        $attributesString = '';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        return '<a href="mailto:' . $email . '"' . $attributesString . '>' . $title . '</a>';
    }

    public static function entities($value)
    {
        return htmlentities($value, ENT_QUOTES, 'UTF-8', false);
    }

    public static function decode($value)
    {
        return html_entity_decode($value, ENT_QUOTES, 'UTF-8');
    }

    public static function ol($list, $attributes = [])
    {
        return self::listing('ol', $list, $attributes);
    }

    public static function ul($list, $attributes = [])
    {
        return self::listing('ul', $list, $attributes);
    }

    protected static function listing($type, $list, $attributes = [])
    {
        $html = '';

        if (count($list) == 0) {
            return $html;
        }

        $attributesString = '';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        $html = "<{$type}{$attributesString}>";

        foreach ($list as $key => $value) {
            $html .= is_array($value)
                ? '<li>' . $key . self::listing($type, $value) . '</li>'
                : '<li>' . $value . '</li>';
        }

        $html .= "</{$type}>";

        return $html;
    }

    public static function dl($list, $attributes = [])
    {
        $attributesString = '';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        $html = "<dl{$attributesString}>";

        foreach ($list as $term => $description) {
            $html .= '<dt>' . $term . '</dt>';
            $html .= '<dd>' . $description . '</dd>';
        }

        return $html . '</dl>';
    }

    public static function meta($name, $content, $attributes = [])
    {
        $attributesString = ' name="' . $name . '" content="' . $content . '"';

        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        return '<meta' . $attributesString . '>';
    }

    public static function tag($tag, $content = '', $attributes = [])
    {
        $attributesString = '';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        return '<' . $tag . $attributesString . '>' . $content . '</' . $tag . '>';
    }

    public static function __callStatic($method, $parameters)
    {
        // Manejar llamadas no implementadas
        return '';
    }
}
