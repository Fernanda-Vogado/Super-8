<?php
/**
 * Emojis usados como ícones na interface.
 * Uso: <?= icone('check') ?>  ou  <?= icone('praia', 'icone-grande') ?>
 */

function icone($nome, $classe = '') {
    $emojis = [
        'praia'    => '🏖️',
        'check'    => '✅',
        'pendente' => '⏳',
        'trofeu'   => '🏆',
        'print'    => '🖨️',
        'dados'    => '🎲',
    ];

    if (!isset($emojis[$nome])) {
        return '';
    }

    $style = $classe === 'icone-grande'
        ? 'font-size:2rem;vertical-align:middle;margin-right:0.5rem'
        : 'margin-right:0.3rem';

    return '<span style="' . $style . '" aria-hidden="true">' . $emojis[$nome] . '</span>';
}
