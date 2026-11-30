<?php

// 1. El contrato de todas las estrategias
interface PricingStrategy
{
    public function calculate(float $amount): float;
}

// 2. Estrategia para Paciente Particular (paga el 100%)
final class PrivatePatientStrategy implements PricingStrategy
{
    public function calculate(float $amount): float
    {
        return $amount;
    }
}

// 3. Estrategia para Obra Social (30% de descuento)
final class InsuranceStrategy implements PricingStrategy
{
    public function __construct(private float $discount = 0.30) {}

    public function calculate(float $amount): float
    {
        return $amount * (1 - $this->discount);
    }
}

// 4. Estrategia para Jubilado (50% de descuento)
final class RetiredStrategy implements PricingStrategy
{
    public function calculate(float $amount): float
    {
        return $amount * 0.5;
    }
}

// 5. LA CLASE NUEVA (Ejercicio 1: Prepaga)
// Asumimos un descuento del 20% (0.20)
final class PrepaidStrategy implements PricingStrategy
{
    public function __construct(private float $discount = 0.20) {}

    public function calculate(float $amount): float
    {
        return $amount * (1 - $this->discount);
    }
}

// 6. La Calculadora refactorizada (Usa Composición)
class PriceCalculator
{
    // Recibe la estrategia por constructor. Ya no tiene switch.
    public function __construct(private PricingStrategy $strategy) {}

    public function calculate(float $amount): float
    {
        return $this->strategy->calculate($amount);
    }

    // Mantenemos la funcionalidad del IVA sin duplicar el switch
    public function calculateWithIva(float $amount): float
    {
        // Primero aplicamos el descuento de la estrategia, luego el IVA (21%)
        return $this->strategy->calculate($amount) * 1.21;
    }
}