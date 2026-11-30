<?php

class DBConfig
{
    public static string $servername = "localhost";
    public static string $username = "root";
    public static string $password = "";

    public static function getConnection(): PDO
    {
        try {
            return new PDO(
                "mysql:host=" . DBConfig::$servername . ";dbname=ifinancas;charset=utf8mb4",
                DBConfig::$username,
                DBConfig::$password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage());
        }
    }


    private static function initializeCategories(): void
    {
        try {
            $conn = self::getConnection();

            $sql = "CREATE TABLE IF NOT EXISTS categorias (
            id INT NOT NULL AUTO_INCREMENT,
            nome VARCHAR(50) NOT NULL UNIQUE,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB;";

            $stmt = $conn->prepare($sql);
            $stmt->execute();

            $conn = null;
        } catch (PDOException $e) {
            echo "Erro ao criar categorias: " . $e->getMessage();
        }
    }

    private static function initializeUsuarios(): void
    {
        try {
            $conn = self::getConnection();

            $sql = "CREATE TABLE IF NOT EXISTS usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            senha VARCHAR(255) NOT NULL,
            is_admin TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;";

            $stmt = $conn->prepare($sql);
            $stmt->execute();

            $conn = null;
        } catch (PDOException $e) {
            echo "Erro ao criar usuarios: " . $e->getMessage();
        }
    }

    private static function initializeFinanca(): void
    {
        try {
            $conn = self::getConnection();

            $sql = "CREATE TABLE IF NOT EXISTS financas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            data DATE NOT NULL,
            descricao VARCHAR(255) NOT NULL,
            valorEmCentavos INT NOT NULL,

            idCategoria INT NOT NULL,
            idUsuario INT NOT NULL,

            createdAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                ON UPDATE CURRENT_TIMESTAMP,

            CONSTRAINT fk_financas_categoria
                FOREIGN KEY (idCategoria)
                REFERENCES categorias(id),

            CONSTRAINT fk_financas_usuario
                FOREIGN KEY (idUsuario)
                REFERENCES usuarios(id)
        ) ENGINE=InnoDB;";

            $stmt = $conn->prepare($sql);
            $stmt->execute();

            $conn = null;
        } catch (PDOException $e) {
            echo "Erro ao criar financas: " . $e->getMessage();
        }
    }

    private static function initializeRequerimento(): void
    {
        try {
            $conn = self::getConnection();

            $sql = "CREATE TABLE IF NOT EXISTS requerimentos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            data DATE NOT NULL,
            descricao VARCHAR(255) NOT NULL,
            valorEmCentavos INT NOT NULL,

            idCategoria INT NOT NULL,
            idUsuario INT NOT NULL,
    
            status VARCHAR(30) NOT NULL DEFAULT 'EM_ESPERA',
            idUsuarioAprovado INT,

            createdAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                ON UPDATE CURRENT_TIMESTAMP,

            CONSTRAINT fk_requerimentos_categoria
                FOREIGN KEY (idCategoria)
                REFERENCES categorias(id),

            CONSTRAINT fk_requerimentos_usuario
                FOREIGN KEY (idUsuario)
                REFERENCES usuarios(id),
            
            CONSTRAINT fk_requerimentos_idUsuarioAprovado
                FOREIGN KEY (idUsuarioAprovado)
                REFERENCES usuarios(id)
        ) ENGINE=InnoDB;";

            $stmt = $conn->prepare($sql);
            $stmt->execute();

            $conn = null;
        } catch (PDOException $e) {
            echo "Erro ao criar requerimentos: " . $e->getMessage();
        }
    }

    private static function initializeCredito(): void
    {
        try {
            $conn = self::getConnection();

            $sql = "CREATE TABLE IF NOT EXISTS creditos (
            idFinancia INT PRIMARY KEY,

            CONSTRAINT fk_creditos_financas
                FOREIGN KEY (idFinancia)
                REFERENCES financas(id)
                ON DELETE CASCADE
        ) ENGINE=InnoDB;";

            $stmt = $conn->prepare($sql);
            $stmt->execute();

            $conn = null;
        } catch (PDOException $e) {
            echo "Erro ao criar creditos: " . $e->getMessage();
        }
    }

    private static function initializeDebito(): void
    {
        try {
            $conn = self::getConnection();

            $sql = "CREATE TABLE IF NOT EXISTS debitos (
            idFinancia INT PRIMARY KEY,
            requerimentoID INT NOT NULL,

            CONSTRAINT fk_debitos_financas
                FOREIGN KEY (idFinancia)
                REFERENCES financas(id)
                ON DELETE CASCADE,

            CONSTRAINT fk_debitos_requerimentos
                FOREIGN KEY (requerimentoID)
                REFERENCES requerimentos(id)
        ) ENGINE=InnoDB;";

            $stmt = $conn->prepare($sql);
            $stmt->execute();

            $conn = null;
        } catch (PDOException $e) {
            echo "Erro ao criar debitos: " . $e->getMessage();
        }
    }


    public static function initializeDB(): void
    {
        self::initializeCategories();
        self::initializeUsuarios();
        self::initializeFinanca();
        self::initializeRequerimento();
        self::initializeCredito();
        self::initializeDebito();
    }


    public static function MockDatabase(): void
    {
        $conn = self::getConnection();

        try {
            $conn->beginTransaction();

            $total = $conn->query("
            SELECT
                (SELECT COUNT(*) FROM financas) +
                (SELECT COUNT(*) FROM requerimentos)
        ")->fetchColumn();

            if ($total > 0) {
                $conn->rollBack();
                return;
            }

            $categorias = [
                "Alimentação",
                "Transporte",
                "Moradia",
                "Lazer",
                "Saúde",
                "Educação"
            ];

            $stmtCategoria = $conn->prepare(
                "INSERT INTO categorias (nome) VALUES (:nome)"
            );

            $idsCategorias = [];

            foreach ($categorias as $categoria) {
                $stmtCategoria->execute([":nome" => $categoria]);
                $idsCategorias[$categoria] = $conn->lastInsertId();
            }

            $usuarios = [
                [
                    "nome" => "Administrador",
                    "email" => "admin@ifinancas.com",
                    "senha" => "12345678",
                    "admin" => 1
                ],
                [
                    "nome" => "Gabriel Castelo",
                    "email" => "gabriel@email.com",
                    "senha" => "12345678",
                    "admin" => 0
                ],
                [
                    "nome" => "João Silva",
                    "email" => "joao@email.com",
                    "senha" => "12345678",
                    "admin" => 0
                ]
            ];

            $stmtUsuario = $conn->prepare("
            INSERT INTO usuarios (nome, email, senha, is_admin)
            VALUES (:nome, :email, :senha, :admin)
        ");

            $idsUsuarios = [];

            foreach ($usuarios as $usuario) {
                $stmtUsuario->execute([
                    ":nome" => $usuario["nome"],
                    ":email" => $usuario["email"],
                    ":senha" => password_hash($usuario["senha"], PASSWORD_DEFAULT),
                    ":admin" => $usuario["admin"]
                ]);

                $idsUsuarios[$usuario["email"]] = $conn->lastInsertId();
            }

            $requerimentos = [
                [
                    "data" => "2026-11-10",
                    "descricao" => "Compra de materiais de escritório",
                    "valor" => 25000,
                    "categoria" => "Educação",
                    "usuario" => "gabriel@email.com",
                    "status" => "EM_ESPERA",
                    "aprovador" => null
                ],
                [
                    "data" => "2026-11-12",
                    "descricao" => "Pagamento de transporte",
                    "valor" => 8500,
                    "categoria" => "Transporte",
                    "usuario" => "gabriel@email.com",
                    "status" => "APROVADO",
                    "aprovador" => "admin@ifinancas.com"
                ],
                [
                    "data" => "2026-11-15",
                    "descricao" => "Compra de alimentos para evento",
                    "valor" => 42000,
                    "categoria" => "Alimentação",
                    "usuario" => "joao@email.com",
                    "status" => "EM_ESPERA",
                    "aprovador" => null
                ],
                [
                    "data" => "2026-11-18",
                    "descricao" => "Compra de equipamentos",
                    "valor" => 150000,
                    "categoria" => "Educação",
                    "usuario" => "gabriel@email.com",
                    "status" => "REPROVADO",
                    "aprovador" => "admin@ifinancas.com"
                ],
                [
                    "data" => "2026-11-20",
                    "descricao" => "Manutenção do espaço",
                    "valor" => 80000,
                    "categoria" => "Moradia",
                    "usuario" => "joao@email.com",
                    "status" => "APROVADO",
                    "aprovador" => "admin@ifinancas.com"
                ]
            ];

            $stmtRequerimento = $conn->prepare("
            INSERT INTO requerimentos
            (data, descricao, valorEmCentavos, idCategoria, idUsuario, status, idUsuarioAprovado)
            VALUES
            (:data, :descricao, :valor, :categoria, :usuario, :status, :aprovador)
        ");

            $idsRequerimentos = [];

            foreach ($requerimentos as $requerimento) {
                $aprovador = $requerimento["aprovador"] !== null
                    ? $idsUsuarios[$requerimento["aprovador"]]
                    : null;

                $stmtRequerimento->execute([
                    ":data" => $requerimento["data"],
                    ":descricao" => $requerimento["descricao"],
                    ":valor" => $requerimento["valor"],
                    ":categoria" => $idsCategorias[$requerimento["categoria"]],
                    ":usuario" => $idsUsuarios[$requerimento["usuario"]],
                    ":status" => $requerimento["status"],
                    ":aprovador" => $aprovador
                ]);

                $idsRequerimentos[] = $conn->lastInsertId();
            }

            $financas = [
                [
                    "data" => "2026-11-05",
                    "descricao" => "Salário mensal",
                    "valor" => 250000,
                    "categoria" => "Moradia",
                    "usuario" => "gabriel@email.com",
                    "tipo" => "credito"
                ],
                [
                    "data" => "2026-11-08",
                    "descricao" => "Compra no supermercado",
                    "valor" => 35000,
                    "categoria" => "Alimentação",
                    "usuario" => "gabriel@email.com",
                    "tipo" => "debito",
                    "requerimento" => 1
                ],
                [
                    "data" => "2026-11-12",
                    "descricao" => "Freelance de desenvolvimento",
                    "valor" => 80000,
                    "categoria" => "Educação",
                    "usuario" => "joao@email.com",
                    "tipo" => "credito"
                ],
                [
                    "data" => "2026-11-15",
                    "descricao" => "Combustível",
                    "valor" => 12000,
                    "categoria" => "Transporte",
                    "usuario" => "gabriel@email.com",
                    "tipo" => "debito",
                    "requerimento" => 2
                ],
                [
                    "data" => "2026-11-20",
                    "descricao" => "Consulta médica",
                    "valor" => 18000,
                    "categoria" => "Saúde",
                    "usuario" => "joao@email.com",
                    "tipo" => "debito",
                    "requerimento" => 3
                ],
                [
                    "data" => "2026-11-25",
                    "descricao" => "Venda de produto",
                    "valor" => 45000,
                    "categoria" => "Lazer",
                    "usuario" => "gabriel@email.com",
                    "tipo" => "credito"
                ]
            ];

            $stmtFinanca = $conn->prepare("
            INSERT INTO financas
            (data, descricao, valorEmCentavos, idCategoria, idUsuario)
            VALUES
            (:data, :descricao, :valor, :categoria, :usuario)
        ");

            $stmtCredito = $conn->prepare("
            INSERT INTO creditos (idFinancia)
            VALUES (:id)
        ");

            $stmtDebito = $conn->prepare("
            INSERT INTO debitos (idFinancia, requerimentoID)
            VALUES (:id, :requerimento)
        ");

            foreach ($financas as $financa) {
                $stmtFinanca->execute([
                    ":data" => $financa["data"],
                    ":descricao" => $financa["descricao"],
                    ":valor" => $financa["valor"],
                    ":categoria" => $idsCategorias[$financa["categoria"]],
                    ":usuario" => $idsUsuarios[$financa["usuario"]]
                ]);

                $idFinanca = $conn->lastInsertId();

                if ($financa["tipo"] === "credito") {
                    $stmtCredito->execute([
                        ":id" => $idFinanca
                    ]);
                } else {
                    $stmtDebito->execute([
                        ":id" => $idFinanca,
                        ":requerimento" => $idsRequerimentos[$financa["requerimento"]]
                    ]);
                }
            }

            $conn->commit();

        } catch (PDOException $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            throw $e;
        }
    }

}

DBConfig::initializeDB();
DBConfig::MockDatabase();