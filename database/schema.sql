CREATE DATABASE IF NOT EXISTS jm_informatica CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE jm_informatica;



CREATE TABLE IF NOT EXISTS `user` (
    id_user BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id_user), UNIQUE KEY uq_user_email (email), KEY idx_user_ativo (ativo)
) ENGINE=InnoDB;



CREATE TABLE IF NOT EXISTS service (
    id_service BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    description VARCHAR(255) NOT NULL,
    price DECIMAL(11,2) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    finished_at DATETIME NULL,
    commission_user DECIMAL(11,2) NULL,
    user_id_user BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (id_service),
    KEY idx_service_user (user_id_user), KEY idx_service_created (created_at), KEY idx_service_finished (finished_at),
    CONSTRAINT fk_service_user FOREIGN KEY (user_id_user) REFERENCES `user` (id_user) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;



INSERT INTO `user` (name, email, password, ativo)
VALUES ('José Silva', 'jose@jminformatica.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1)
ON DUPLICATE KEY UPDATE name = VALUES(name), ativo = 1;

SET @demo_user_id = (SELECT id_user FROM `user` WHERE email = 'jose@jminformatica.com' LIMIT 1);

INSERT INTO service (description, price, created_at, update_at, finished_at, commission_user, user_id_user)
SELECT 'Troca de tela de notebook', 425.00, NOW() - INTERVAL 3 DAY, NOW() - INTERVAL 3 DAY, NULL, NULL, @demo_user_id
WHERE NOT EXISTS (SELECT 1 FROM service WHERE description = 'Troca de tela de notebook' AND user_id_user = @demo_user_id);

INSERT INTO service (description, price, created_at, update_at, finished_at, commission_user, user_id_user)
SELECT 'Limpeza de computador', 100.00, NOW() - INTERVAL 8 DAY, NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 2 DAY, 5.00, @demo_user_id
WHERE NOT EXISTS (SELECT 1 FROM service WHERE description = 'Limpeza de computador' AND user_id_user = @demo_user_id);

