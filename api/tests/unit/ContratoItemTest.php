<?php

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use src\model\ContratoItem;

#[CoversClass(ContratoItem::class)]
class ContratoItemTest extends TestCase
{
    /**
     * @test
     * @title Deve calcular o valor final de um item de contrato que tenha desconto com sucesso
     *
     */
    public function testCalculaValorFinalComDescontoSucesso(): void
    {
        $contratoItem = new ContratoItem();
        $contratoItem->setQuantidade(2);
        $contratoItem->setValorUnitario(100);
        $contratoItem->setQtdItensDesconto(1);
        $contratoItem->setPercentualDesconto(10);

        $resultadoObtido = $contratoItem->getValorFinal();

        $this->assertEquals(180, $resultadoObtido);
    }

    /**
     * @test
     * @title Deve calcular o valor final de um item de contrato que não tenha desconto com sucesso
     *
     */
    public function testCalculaValorFinalSemDescontoSucesso(): void
    {
        $contratoItem = new ContratoItem();
        $contratoItem->setQuantidade(2);
        $contratoItem->setValorUnitario(100);
        $contratoItem->setQtdItensDesconto(5);
        $contratoItem->setPercentualDesconto(10);

        $resultadoObtido = $contratoItem->getValorFinal();

        $this->assertEquals(200, $resultadoObtido);
    }
}