<?php

namespace src\enum\contrato;

/**
 * Contrato Situação Enum
 * @package src
 * @subpackage enum
 * @author Victor Ramos <httpsvictorramos@gmail.com>
 * @since 16/09/2026
 */
enum ContratoSituacaoEnum: int {

    case SITUACAO_ATIVO     = 1;
    case SITUACAO_CANCELADO = 2;
}