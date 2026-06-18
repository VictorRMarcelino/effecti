<?php

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use src\model\Contrato;
use src\model\ContratoItem;

#[CoversClass(Contrato::class)]
class ContratoTest extends TestCase
{
    /**
     * @test
     * @title Deve calcular o valor final de um contrato com sucesso
     *
     */
    public function testCalculaValorFinalContraatoSucesso(): void
    {
        $contratoItem = new ContratoItem();
        $contratoItem->setQuantidade(2);
        $contratoItem->setValorUnitario(100);
        $contratoItem->setQtdItensDesconto(1);
        $contratoItem->setPercentualDesconto(10);

        $contratoItemDois = new ContratoItem();
        $contratoItemDois->setQuantidade(3);
        $contratoItemDois->setValorUnitario(500);
        $contratoItemDois->setQtdItensDesconto(1);
        $contratoItemDois->setPercentualDesconto(10);

        $contrato = new Contrato();
        $contrato->addItem($contratoItem);
        $contrato->addItem($contratoItemDois);

        $resultadoObtido = $contrato->getValorTotal();

        $this->assertEquals(1530, $resultadoObtido);
    }
}