<?php
function render_form_input($id, $name, $label, $type = 'text', $placeholder = '', $required = false, $extraAttrs = '') {
    $requiredAttr = $required ? 'required' : '';
    $placeholderAttr = $placeholder ? 'placeholder="' . htmlspecialchars($placeholder) . '"' : '';
    echo <<<HTML
    <div class="form-group">
        <label class="form-label" for="{$id}">{$label}</label>
        <input type="{$type}" id="{$id}" name="{$name}" class="form-input" {$placeholderAttr} {$requiredAttr} {$extraAttrs}>
    </div>
HTML;
}

function render_form_select($id, $name, $label, $options = [], $required = false) {
    $requiredAttr = $required ? 'required' : '';
    echo <<<HTML
    <div class="form-group">
        <label class="form-label" for="{$id}">{$label}</label>
        <select id="{$id}" name="{$name}" class="form-input" {$requiredAttr}>
HTML;
    foreach ($options as $value => $text) {
        echo '<option value="' . htmlspecialchars($value) . '">' . htmlspecialchars($text) . '</option>';
    }
    echo '</select></div>';
}

function render_filter_row($filters = []) {
    echo '<div class="filter-row">';
    foreach ($filters as $filter) {
        echo '<div class="filter-group">';
        if (isset($filter['label'])) {
            echo '<label class="form-label">' . htmlspecialchars($filter['label']) . '</label>';
        }
        if ($filter['type'] === 'text') {
            echo '<input type="text" id="' . htmlspecialchars($filter['id']) . '" class="form-input" placeholder="' . htmlspecialchars($filter['placeholder'] ?? '') . '">';
        } elseif ($filter['type'] === 'select') {
            echo '<select id="' . htmlspecialchars($filter['id']) . '" class="form-input">';
            foreach ($filter['options'] ?? [] as $value => $text) {
                echo '<option value="' . htmlspecialchars($value) . '">' . htmlspecialchars($text) . '</option>';
            }
            echo '</select>';
        }
        echo '</div>';
    }
    echo '<button type="button" class="btn-primary self-end" data-action="aplicarFiltros"><i class="fas fa-filter"></i> Filtrar</button>';
    echo '</div>';
}
