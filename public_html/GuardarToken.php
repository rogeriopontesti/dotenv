<?php

class GuardarToken {
    private ?string $tokenEnviado;
    private ?string $tokenReal;

    public function __construct(?string $tokenEnviado) {
        $this->tokenEnviado = $tokenEnviado;
        $this->tokenReal = $_ENV['API_SECRET_TOKEN'] ?? null;
    }

    public function autenticar(): void {
        echo "==========================================" . PHP_EOL;
        echo "ARQUITETURA WEB POO: PRODUÇÃO" . PHP_EOL;
        echo "==========================================" . PHP_EOL;

        if ($this->tokenEnviado === null) {
            echo "Erro 401: Token de autorização ausente!" . PHP_EOL;
            echo "Use: php index.php [seu_token]" . PHP_EOL;
            echo "==========================================" . PHP_EOL;
            exit;
        }

        if ($this->tokenEnviado === $this->tokenReal) {
            echo "Acesso Liberado!" . PHP_EOL;
            echo "Recursos da Rota: [Dados carregados em segurança]" . PHP_EOL;
        } else {
            echo "Erro 403: Token inválido! Acesso Negado." . PHP_EOL;
        }
        echo "==========================================" . PHP_EOL;
    }
}

