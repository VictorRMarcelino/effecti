import type { ContratoItem } from "./ContratoItem";

export interface Contrato {
    id?: string;
    cliente_id: string;
    data_inicio: string;
    data_inicio_formatada: string;
    data_termino?: string;
    data_termino_formatada: string;
    situacao: number;
    itens: ContratoItem[];
    valor_total: string;
}