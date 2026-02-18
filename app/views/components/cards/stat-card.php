<?php
function render_stat_card($icon, $value, $label, $color = 'blue', $id = '') {
    $colors = [
        'blue' => 'from-blue-500 to-blue-600',
        'amber' => 'from-amber-400 to-orange-500',
        'emerald' => 'from-emerald-400 to-emerald-600',
        'cyan' => 'from-cyan-400 to-cyan-600',
        'purple' => 'from-purple-500 to-purple-600',
        'red' => 'from-red-500 to-red-600',
    ];
    $bgColor = $colors[$color] ?? $colors['blue'];
    $idAttr = $id ? 'id="' . htmlspecialchars($id) . '"' : '';
    
    echo <<<HTML
    <div class="stat-card group">
        <div class="absolute top-0 right-0 w-24 h-24 bg-{$color}-500/10 rounded-full blur-2xl -mr-8 -mt-8 transition-all group-hover:bg-{$color}-500/20"></div>
        
        <div class="flex items-center gap-4 relative z-10">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br {$bgColor} flex items-center justify-center shadow-lg shadow-{$color}-500/30 flex-shrink-0">
                <i class="{$icon} text-white text-xl"></i>
            </div>
            <div>
                <p class="text-3xl font-bold text-slate-800" {$idAttr}>{$value}</p>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{$label}</p>
            </div>
        </div>
    </div>
HTML;
}

function render_content_card($title, $content, $icon = '') {
    $iconHtml = $icon ? '<i class="' . htmlspecialchars($icon) . ' text-blue-500"></i>' : '';
    echo <<<HTML
    <div class="content-card">
        <h3 class="card-title">{$iconHtml} {$title}</h3>
        {$content}
    </div>
HTML;
}
