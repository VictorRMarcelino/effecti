CREATE TABLE contrato_itens (
	id character(26) NOT NULL,
    servico_id BIGINT NOT NULL,
    quantidade SMALLINT NOT NULL,
    valor_unitario NUMERIC (8,2) NOT NULL,
);

ALTER TABLE contrato_itens ADD CONSTRAINT PK_contrato_itens PRIMARY KEY (id);
ALTER TABLE contrato_itens ADD CONSTRAINT FK_contrato_itens_contratos FOREIGN KEY(servico_id) REFERENCES servicos(id);