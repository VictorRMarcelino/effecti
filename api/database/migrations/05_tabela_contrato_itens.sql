CREATE TABLE contrato_itens (
	id SERIAL NOT NULL,
    contrato_id character(26) NOT NULL,
    servico_id BIGINT NOT NULL,
    quantidade SMALLINT NOT NULL,
    valor_unitario NUMERIC (8,2) NOT NULL,
    qtd_itens_desconto SMALLINT DEFAULT 0,
    percentual_desconto SMALLINT DEFAULT 0
);

ALTER TABLE contrato_itens ADD CONSTRAINT PK_contrato_itens PRIMARY KEY (id);
ALTER TABLE contrato_itens ADD CONSTRAINT FK_contrato_itens_contratos FOREIGN KEY(contrato_id) REFERENCES contratos(id);
ALTER TABLE contrato_itens ADD CONSTRAINT FK_contrato_itens_servico FOREIGN KEY(servico_id) REFERENCES servicos(id);