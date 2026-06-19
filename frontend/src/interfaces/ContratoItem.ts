export interface ContratoItem {
    id?: number;
    contrato_id: string;
    servico_id: number;
    quantidade: number;
    valor_unitario: string;
    qtd_itens_desconto: number;
    percentual_desconto: number;
}