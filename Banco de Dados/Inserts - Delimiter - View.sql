USE gerenciamento_gado;

-- Inserir raças básicas
INSERT INTO racas (nome_raca, descricao) VALUES
('Holandesa', 'Raça leiteira de alta produção'),
('Jersey', 'Raça leiteira com alto teor de gordura'),
('Gir', 'Raça adaptada a climas tropicais'),
('Girolando', 'Mestiço de Gir com Holandês');

-- Inserir animais exemplo
INSERT INTO animais (brinco, nome, data_nascimento, sexo, id_raca, brinco_mae, brinco_pai) VALUES
(1001, 'Mimosa', '2018-05-15', 'F', 1, NULL, NULL),
(1002, 'Flor', '2019-03-20', 'F', 2, 1001, NULL),
(1003, 'Estrela', '2020-07-10', 'F', 3, 1001, NULL),
(2001, 'Touro1', '2017-01-10', 'M', 1, NULL, NULL);

-- Inserir produção de leite exemplo
INSERT INTO producao_leite (brinco_animal, data_producao, quantidade_manha, quantidade_tarde, observacoes) VALUES
(1001, CURDATE(), 12.5, 10.2, 'Produção normal'),
(1001, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 13.0, 9.8, 'Sem observações'),
(1002, CURDATE(), 10.2, 8.5, 'Levemente abaixo do normal');

-- Procedure para registrar produção de leite
DELIMITER //
CREATE PROCEDURE RegistrarProducaoLeite(
    IN p_brinco INT,
    IN p_data DATE,
    IN p_manha DECIMAL(10,2),
    IN p_tarde DECIMAL(10,2),
    IN p_obs TEXT
)
BEGIN
    DECLARE animal_existe INT;
    
    SELECT COUNT(*) INTO animal_existe FROM animais WHERE brinco = p_brinco;
    
    IF animal_existe = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Animal não encontrado';
    ELSEIF p_manha < 0 OR p_tarde < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Quantidades não podem ser negativas';
    ELSE
        INSERT INTO producao_leite (brinco_animal, data_producao, quantidade_manha, quantidade_tarde, observacoes)
        VALUES (p_brinco, p_data, p_manha, p_tarde, p_obs);
    END IF;
END //
DELIMITER ;

-- Procedure para obter produção por período
DELIMITER //
CREATE PROCEDURE ObterProducaoPeriodo(
    IN p_brinco INT,
    IN p_inicio DATE,
    IN p_fim DATE
)
BEGIN
    IF p_brinco IS NULL THEN
        SELECT a.brinco, a.nome, p.data_producao, p.quantidade_manha, 
               p.quantidade_tarde, p.total_dia, p.observacoes
        FROM producao_leite p
        JOIN animais a ON p.brinco_animal = a.brinco
        WHERE p.data_producao BETWEEN p_inicio AND p_fim
        ORDER BY p.data_producao;
    ELSE
        SELECT a.brinco, a.nome, p.data_producao, p.quantidade_manha, 
               p.quantidade_tarde, p.total_dia, p.observacoes
        FROM producao_leite p
        JOIN animais a ON p.brinco_animal = a.brinco
        WHERE a.brinco = p_brinco AND p.data_producao BETWEEN p_inicio AND p_fim
        ORDER BY p.data_producao;
    END IF;
END //
DELIMITER ;

-- View para produção diária resumida
CREATE VIEW view_producao_diaria AS
SELECT 
    p.data_producao,
    COUNT(DISTINCT p.brinco_animal) AS animais_ordenhados,
    SUM(p.quantidade_manha) AS total_manha,
    SUM(p.quantidade_tarde) AS total_tarde,
    SUM(p.total_dia) AS total_dia
FROM producao_leite p
GROUP BY p.data_producao
ORDER BY p.data_producao DESC;

-- View para histórico completo do animal
CREATE VIEW view_historico_animal AS
SELECT 
    a.brinco,
    a.nome,
    r.nome_raca,
    a.data_nascimento,
    TIMESTAMPDIFF(YEAR, a.data_nascimento, CURDATE()) AS idade,
    (SELECT COUNT(*) FROM producao_leite WHERE brinco_animal = a.brinco) AS total_ordenhas,
    (SELECT SUM(total_dia) FROM producao_leite WHERE brinco_animal = a.brinco) AS total_leite_produzido,
    (SELECT MAX(data_evento) FROM historico_saude WHERE brinco_animal = a.brinco) AS ultimo_evento_saude
FROM animais a
JOIN racas r ON a.id_raca = r.id_raca;