<?php
use PHPUnit\Framework\TestCase;
use App\Calculator;

class CalculatorTest extends TestCase{
    private $calculator;

    protected function setUp(): void {
        $this->calculator = new Calculator();
    }

        // soma de números positivos
    public function testSomar() {
        // soma de números positivos
        $a = 5;
        $b = 5;
        $esperado = 10;

        $resultado = $this->calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);

        // soma de números negativos
        $a = -2;
        $b = -3;
        $esperado = -5;

        $resultado = $this->calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);

        // soma com zero
        $a = 9;
        $b = 0;
        $esperado = 9;

        $resultado = $this->calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    // soma de números negativos
    public function testSomarNegativos() {
        
        $a = -2;
        $b = -3;
        $esperado = -5;

        $resultado = $this->calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);

        // soma com zero
        $a = 9;
        $b = 0;
        $esperado = 9;

        $resultado = $this->calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    // soma com zero
    public function testSomarZero() {
        
        $a = 9;
        $b = 0;
        $esperado = 9;

        $resultado = $this->calculator->somar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    // subtração normal
    public function testSubtrair() {
        
        $a = 9;
        $b = 4;
        $esperado = 5;

        $resultado = $this->calculator->subtrair($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    // subtração para dar resultado negativo
    public function testSubtrairNegativo() {
        
        $a = 10;
        $b = 15;
        $esperado = -5;

        $resultado = $this->calculator->subtrair($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

     // multiplicação com positivos
    public function testMultiplicar() {
        
        $a = 10;
        $b = 10;
        $esperado = 100;

        $resultado = $this->calculator->multiplicar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    // multiplicação com zero
    public function testMultiplicarZero() {
        
        $a = 12;
        $b = 0;
        $esperado = 0;

        $resultado = $this->calculator->multiplicar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    // multiplicação com negativos
    public function testMultiplicarNegativo() {
        
        $a = -10;
        $b = -10;
        $esperado = 100;

        $resultado = $this->calculator->multiplicar($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    // divisão exata
    public function testDividir() {
        
        $a = 10;
        $b = 2;
        $esperado = 5;

        $resultado = $this->calculator->dividir($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    // divisão com resultado decimal
    public function testDividirDecimal() {
        
        $a = 11;
        $b = 2;
        $esperado = 5.5;

        $resultado = $this->calculator->dividir($a, $b);
        $this->assertEquals($esperado, $resultado);
    }

    // divisão por zero com exeção
    public function testDividirPorZero() {
        
        $a = 5;
        $b = 0;
        $this->calculator->dividir($a, $b);
        
        $this->expectException(\InvalidArgumentException::class);
    }

    // potência com exponente positivo
    public function testPotencia() {
        
        $base = 10;
        $expoente = 2;
        $esperado = 100;

        $resultado = $this->calculator->potencia($base, $expoente);
        $this->assertEquals($esperado, $resultado);
    }

    // potência com expoente zero
    public function testPotenciaZero() {
        
        $base = 19;
        $expoente = 0;
        $esperado = 1;

        $resultado = $this->calculator->potencia($base, $expoente);
        $this->assertEquals($esperado, $resultado);
    }

    // potência com exponente negativo
    public function testPotenciaNegativo() {
        
        $base = 5;
        $expoente = -2;
        $esperado = 0.04;

        $resultado = $this->calculator->potencia($base, $expoente);
        $this->assertEquals($esperado, $resultado);
    }

     // raiz quadrada com número positivo
    public function testRaizPositivo() {
        
        $numero = 100;
        $esperado = 10;

        $resultado = $this->calculator->raizQuadrada($numero);
        $this->assertEquals($esperado, $resultado);
    }

    // raiz quadrada de zero
    public function testRaizZero() {
        
        $numero = 0;
        $esperado = 0;

        $resultado = $this->calculator->raizQuadrada($numero);
        $this->assertEquals($esperado, $resultado);
    }

    // raiz quadrada com negativo e exeção
    public function testRaizNegativo() {
        
        $numero = -100;
        $resultado = $this->calculator->raizQuadrada($numero);

        $this->expectException(\InvalidArgumentException::class);
    }

    // fatoral de zero
    public function testFatorialZero() {
        
        $numero = 0;
        $esperado = 1;

        $resultado = $this->calculator->fatorial($numero);
        $this->assertEquals($esperado, $resultado);
    }

    // fatoral de um
    public function testFatorialUm() {
        
        $numero = 1;
        $esperado = 1;

        $resultado = $this->calculator->fatorial($numero);
        $this->assertEquals($esperado, $resultado);
    }

    // fatoral de um número maior
    public function testFatorialMaior() {
        
        $numero = 9;
        $esperado = 362880;

        $resultado = $this->calculator->fatorial($numero);
        $this->assertEquals($esperado, $resultado);
    }

    // fatoral de um número negativo
    public function testFatorialNegativo() {
        
        $numero = -5;
        $resultado = $this->calculator->fatorial($numero);

        $this->expectException(\InvalidArgumentException::class);
    }

    // número par positivo par
    public function testParPositivoPar() {
        
        $numero = 8;
        $esperado = true;

        $resultado = $this->calculator->ehPar($numero);
        $this->assertEquals($esperado, $resultado);
    }

    // número par positivo impar
    public function testParPositivoImpar() {
        
        $numero = 9;
        $esperado = false;

        $resultado = $this->calculator->ehPar($numero);
        $this->assertEquals($esperado, $resultado);
    }

    // número par zero
    public function testParZero() {
        
        $numero = 0;
        $esperado = true;

        $resultado = $this->calculator->ehPar($numero);
        $this->assertEquals($esperado, $resultado);
    }

    // número par negativo
    public function testParNegativoPositivoPar() {
        
        $numero = -8;
        $esperado = true;

        $resultado = $this->calculator->ehPar($numero);
        $this->assertEquals($esperado, $resultado);
    }

    // número ímpar negativo 
    public function testParNegativoPositivoImpar() {
        
        $numero = -9;
        $esperado = false;

        $resultado = $this->calculator->ehPar($numero);
        $this->assertEquals($esperado, $resultado);
    }

    // média de vários números
    public function testMediaVariosNumeros() {
        
        $numeros = [3,5,9,19,20,22];
        $esperado = 13;

        $resultado = $this->calculator->media($numeros);
        $this->assertEquals($esperado, $resultado);
    }

    // média de um número
    public function testMediaUmNumero() {
        
        $numeros = [19];
        $esperado = 19;

        $resultado = $this->calculator->media($numeros);
        $this->assertEquals($esperado, $resultado);
    }

    // média de nenhum número
    public function testMediaNenhumNumero() {
        
        $numeros = [];
        $esperadoMaiorNumeroVazio = 0;

        $resultado = $this->calculator->maiorNumero($numeros);
        $this->assertEquals($esperadoMaiorNumeroVazio, $resultado);
    }



    
    }










