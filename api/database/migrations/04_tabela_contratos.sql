CREATE TABLE contratos (
	id character(26) NOT NULL,
    cliente_id character(26) NOT NULL,
    data_inicio timestamp(0) without time zone NOT NULL,
    data_termino timestamp(0) without time zone,
    situacao smallint NOT NULL
);

ALTER TABLE contratos ADD CONSTRAINT PK_contratos PRIMARY KEY (id);
ALTER TABLE contratos ADD CONSTRAINT CK_contratos_situacao CHECK (situacao IN (0,1));
ALTER TABLE contratos ADD CONSTRAINT FK_contratos_clientes FOREIGN KEY(cliente_id) REFERENCES clientes(id);