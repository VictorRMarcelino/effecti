CREATE TABLE servicos (
	id SERIAL NOT NULL,
	nome VARCHAR(255) NOT NULL,
    valor_base_mensal NUMERIC (8,2) NOT NULL,
);

ALTER TABLE servicos ADD CONSTRAINT PK_servicos PRIMARY KEY (id);