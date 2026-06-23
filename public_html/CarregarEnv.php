<?php

declare(strict_types=1);

class CarregarEnv {

    private string $caminho;

    public function __construct(string $caminho) {
        $this->caminho = $caminho;
    }

    public function carregar(): void {
        if (!file_exists($this->caminho)) {
            return;
        }

        $linhas = file($this->caminho, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($linhas as $linha) {
            if (str_starts_with(trim($linha), '#')) {
                continue;
            }

            if (str_contains($linha, '=')) {
                [$chave, $valor] = explode('=', $linha, 2);
                $_ENV[trim($chave)] = trim($valor);
            }
        }
    }
}
