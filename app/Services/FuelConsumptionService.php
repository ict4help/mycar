<?php

namespace App\Services;

use App\Models\CarGarage;
use App\Models\CarExpense;
use App\Models\CarExpenseType;

class FuelConsumptionService
{
    /**
     * Calculate fuel consumption for the default car.
     */
    public function calculateForDefaultCar()
    {
        /** STEP 1 – Get default car */
        $car = CarGarage::mine()->default()->first();
        // dd($car);

        if (!$car) {
            return null; // No default car set
        }

        $carId     = $car->id;
        $fuelType  = $car->carfueltype;    // Gasoline / LPG
        $fuelUnit  = $car->carfuelunit;    // e.g. Liters
        $fuelTypeName = optional($car->carFuelType)->name;
        $fuelUnitName = optional($car->carFuelUnit)->name;

        // Because the expensestype from CarExpenses is not the same with the carfueltype from CarGarage, we have to correlate them here
        $expensesFuelType = CarExpenseType::mine()->where('fueltypecode', $fuelType)->first();
        // dd($expensesFuelType);

        if (!$expensesFuelType) return null;

        /** STEP 2 – Get last 2 FULL TANK events */
        $fullTanks = CarExpense::mine()
            ->where('carid', $carId)
            ->where('tankfull', 'YES')
            ->where('expensestype', $expensesFuelType->id)
            ->orderByDesc('carodometer')
            ->take(2)
            ->get();
        // dd($fullTanks);

        if ($fullTanks->count() < 2) return null; // Not enough data to compute

        $startOdo = (float) $fullTanks[1]->carodometer; // previous
        $endOdo   = (float) $fullTanks[0]->carodometer; // last
        $totalDistance = $endOdo - $startOdo;

        /** STEP 3 – Select fuel records BETWEEN the two full tank events */
        $records = CarExpense::mine()
            ->where('carid', $carId)
            // ->whereBetween('carodometer', [$startOdo, $endOdo]) // We don't use this since we don't need the last tankfull
            ->where('carodometer', '>=', $startOdo)   // keep the first tankfull
            ->where('carodometer', '<', $endOdo)      // exclude the last tankfull
            ->where('expensestype', $expensesFuelType->id)
            ->orderBy('carodometer')
            ->get();

        /** STEP 4 — Calculate odometer progression per fuel type */
        $otherFuelDistance = 0;
        $totalFuelQty  = 0;
        $totalFuelCost = 0;
        $lastOdo = $startOdo;

        /*foreach ($records as $rec) {
            $stepDistance = max(0, $rec->carodometer - $lastOdo);
            // dd($stepDistance);

            if ($rec->expensestype != $fuelType) {
                // distance driven on a different fuel → subtract it
                $otherFuelDistance += $stepDistance;
            } else {
                // same fuel → add qty + cost
                $totalFuelQty  += $rec->expensesqty;
                $totalFuelCost += $rec->expensescost;
            }

            $lastOdo = $rec->carodometer;
        }*/
        // dd($lastOdo);

        /** STEP 4 — Real fuel distance */
        // $realDistance = $totalDistance - $otherFuelDistance;

        foreach ($records as $rec) {
            $totalFuelQty  += $rec->expensesqty;
            $totalFuelCost += $rec->expensescost;
        }

        $realDistance = $totalDistance;

        if ($realDistance <= 0) return null;

        /** Avoid division errors */
        $consumption = ($totalFuelQty / $realDistance) * 100;
        $costPer100  = ($totalFuelCost / $realDistance) * 100;
        /*$consumption = $realDistance > 0 ? ($totalQty / $realDistance) * 100 : 0;
        $costPer100  = $realDistance > 0 ? ($totalCost / $realDistance) * 100 : 0;*/

        return [
            'car'            => $car->name,
            'fuel_type'      => $fuelType,
            'fuel_type_name' => $fuelTypeName,
            'fuel_unit'      => $fuelUnitName,
            'from_odometer'  => $startOdo,
            'to_odometer'    => $endOdo,
            'distance'       => $realDistance,
            'fuel_qty'       => $totalFuelQty,
            'fuel_cost'      => $totalFuelCost,
            'consumption'    => $consumption, // L per 100 km
            'cost_per_100km' => $costPer100,
            'records'        => $records,
        ];
    }
}
