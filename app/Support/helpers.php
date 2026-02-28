<?php

if (!function_exists('link_to_route')) {
    function link_to_route($route, $title = null, $parameters = [], $attributes = [])
    {
        $url = route($route, $parameters);
        $title = $title ?? $route;

        $attributesString = '';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        return '<a href="' . $url . '"' . $attributesString . '>' . $title . '</a>';
    }
}

if (!function_exists('link_to')) {
    function link_to($url, $title = null, $attributes = [], $secure = null)
    {
        $title = $title ?? $url;

        $attributesString = '';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        return '<a href="' . $url . '"' . $attributesString . '>' . $title . '</a>';
    }
}

if (!function_exists('link_to_asset')) {
    function link_to_asset($asset, $title = null, $attributes = [], $secure = null)
    {
        $url = asset($asset);
        $title = $title ?? $asset;

        $attributesString = '';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        return '<a href="' . $url . '"' . $attributesString . '>' . $title . '</a>';
    }
}

if (!function_exists('link_to_action')) {
    function link_to_action($action, $title = null, $parameters = [], $attributes = [])
    {
        // Parsear el action string (ej: 'CampanaController@listarCampanas')
        list($controller, $method) = explode('@', $action);

        // Si el action no tiene namespace completo, agregarlo
        if (strpos($controller, '\\') === false) {
            $fullController = 'App\\Http\\Controllers\\' . $controller;
        } else {
            $fullController = $controller;
        }

        try {
            $url = action([$fullController, $method], $parameters);
        } catch (\Exception $e) {
            // Si action() falla, intentar construir la URL manualmente
            // Esto es un fallback básico
            $url = url($method) . '/' . implode('/', $parameters);
        }

        $title = $title ?? $action;

        $attributesString = '';
        foreach ($attributes as $key => $value) {
            $attributesString .= ' ' . $key . '="' . $value . '"';
        }

        return '<a href="' . $url . '"' . $attributesString . '>' . $title . '</a>';
    }
}
