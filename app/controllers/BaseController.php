<?php
namespace VintageMagazine\Controllers;

class BaseController {
    protected function render(string $view, array $params = []) {
        extract($params);
        require __DIR__ . '/../views/' . $view;
    }
}
