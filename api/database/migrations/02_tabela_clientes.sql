CREATE TABLE clientes (
	id character(26) NOT NULL,
	nome VARCHAR(255) NOT NULL,
	email VARCHAR(255) NOT NULL,
    cpf_cnpj VARCHAR(14) NOT NULL UNIQUE, 
    situacao smallint NOT NULL
);

ALTER TABLE clientes ADD CONSTRAINT PK_clientes PRIMARY KEY (id);
ALTER TABLE clientes ADD CONSTRAINT CK_clientes_situacao CHECK (situacao IN (0,1));