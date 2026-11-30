<?php
/**
 * Configuração do Minos.
 * Os valores podem ser sobrescritos por variáveis de ambiente (útil no Docker).
 */
$env = static function (string $nome, string $padrao): string {
    $v = getenv($nome);
    return ($v === false) ? $padrao : $v;
};

return [
    'db_host'           => $env('MINOS_DB_HOST', '127.0.0.1'),
    'db_port'           => $env('MINOS_DB_PORT', '3306'),
    'db_name'           => $env('MINOS_DB_NAME', 'minos'),
    'db_user'           => $env('MINOS_DB_USER', 'root'),
    'db_pass'           => $env('MINOS_DB_PASS', ''),
    // Prazo padrão (em dias) sugerido para devolução
    'prazo_padrao_dias' => (int) $env('MINOS_PRAZO_PADRAO', '7'),
];
