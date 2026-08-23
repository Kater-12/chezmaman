<?php
// database/seeders/ProductSeeder.php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Clear existing
        Product::truncate();

        // ============================================================
        // 1. ATTIÈKÈ
        // ============================================================

        // Attièkè au Poisson (sans aloco)
        $this->createProduct('Attièkè au Poisson (1200 FCFA)', 'attièkè - Attièkè au Poisson', 'attièkè', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT2Z72yVUiyjyAFebb8zo_nmCtkYGYksMwroOeeI5t5uA&s=10');
        $this->createProduct('Attièkè au Poisson (1500 FCFA)', 'attièkè - Attièkè au Poisson', 'attièkè', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT2Z72yVUiyjyAFebb8zo_nmCtkYGYksMwroOeeI5t5uA&s=10');
        $this->createProduct('Attièkè au Poisson (2000 FCFA)', 'attièkè - Attièkè au Poisson', 'attièkè', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT2Z72yVUiyjyAFebb8zo_nmCtkYGYksMwroOeeI5t5uA&s=10');

        // Attièkè + Aileron (sans aloco)
        $this->createProduct('Attièkè + Aileron (1500 FCFA)', 'attièkè - Attièkè + Aileron', 'attièkè', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9JmpMqBTFzjBX8LSAVjGnnWIGPyn9f3bwO8D2lqCg5A&s=10');
        $this->createProduct('Attièkè + Aileron (2000 FCFA)', 'attièkè - Attièkè + Aileron', 'attièkè', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9JmpMqBTFzjBX8LSAVjGnnWIGPyn9f3bwO8D2lqCg5A&s=10');

        // Attièkè + Cuisse (sans aloco)
        $this->createProduct('Attièkè + Cuisse (1500 FCFA)', 'attièkè - Attièkè + Cuisse', 'attièkè', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSsalZWFNlsF3UUbpHoBbDyDDr55vTq0LDAuYG1LbRPAQ&s=10');
        $this->createProduct('Attièkè + Cuisse (2000 FCFA)', 'attièkè - Attièkè + Cuisse', 'attièkè', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSsalZWFNlsF3UUbpHoBbDyDDr55vTq0LDAuYG1LbRPAQ&s=10');

        // Attièkè + Poisson + Aloco
        $this->createProduct('Attièkè + Poisson + Aloco (1200 FCFA)', 'attièkè - Attièkè + Poisson + Aloco', 'attièkè', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRvx_X7pf8r56yPvIl_IMZGI99ALFL2NwTxrO7qc1Da0Q&s=10');
        $this->createProduct('Attièkè + Poisson + Aloco (1500 FCFA)', 'attièkè - Attièkè + Poisson + Aloco', 'attièkè', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRvx_X7pf8r56yPvIl_IMZGI99ALFL2NwTxrO7qc1Da0Q&s=10');
        $this->createProduct('Attièkè + Poisson + Aloco (1700 FCFA)', 'attièkè - Attièkè + Poisson + Aloco', 'attièkè', 1700, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRvx_X7pf8r56yPvIl_IMZGI99ALFL2NwTxrO7qc1Da0Q&s=10');
        $this->createProduct('Attièkè + Poisson + Aloco (2000 FCFA)', 'attièkè - Attièkè + Poisson + Aloco', 'attièkè', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRvx_X7pf8r56yPvIl_IMZGI99ALFL2NwTxrO7qc1Da0Q&s=10');

        // Attièkè + Aileron + Aloco
        $this->createProduct('Attièkè + Aileron + Aloco (1200 FCFA)', 'attièkè - Attièkè + Aileron + Aloco', 'attièkè', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSdUr9er73B4rBOQVEzv-t-324TJLqoqVjh5slLUGxcnA&s=10');
        $this->createProduct('Attièkè + Aileron + Aloco (1500 FCFA)', 'attièkè - Attièkè + Aileron + Aloco', 'attièkè', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSdUr9er73B4rBOQVEzv-t-324TJLqoqVjh5slLUGxcnA&s=10');
        $this->createProduct('Attièkè + Aileron + Aloco (1700 FCFA)', 'attièkè - Attièkè + Aileron + Aloco', 'attièkè', 1700, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSdUr9er73B4rBOQVEzv-t-324TJLqoqVjh5slLUGxcnA&s=10');
        $this->createProduct('Attièkè + Aileron + Aloco (2000 FCFA)', 'attièkè - Attièkè + Aileron + Aloco', 'attièkè', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSdUr9er73B4rBOQVEzv-t-324TJLqoqVjh5slLUGxcnA&s=10');
        $this->createProduct('Attièkè + Aileron + Aloco (2500 FCFA)', 'attièkè - Attièkè + Aileron + Aloco', 'attièkè', 2500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSdUr9er73B4rBOQVEzv-t-324TJLqoqVjh5slLUGxcnA&s=10');

        // Attièkè + Cuisse + Aloco
        $this->createProduct('Attièkè + Cuisse + Aloco (1200 FCFA)', 'attièkè - Attièkè + Cuisse + Aloco', 'attièkè', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0LRpAN1Tm4S86or-G2Ce8GS6cIaI1E6ao0RpIt03sPQ&s=10');
        $this->createProduct('Attièkè + Cuisse + Aloco (1500 FCFA)', 'attièkè - Attièkè + Cuisse + Aloco', 'attièkè', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0LRpAN1Tm4S86or-G2Ce8GS6cIaI1E6ao0RpIt03sPQ&s=10');
        $this->createProduct('Attièkè + Cuisse + Aloco (1700 FCFA)', 'attièkè - Attièkè + Cuisse + Aloco', 'attièkè', 1700, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0LRpAN1Tm4S86or-G2Ce8GS6cIaI1E6ao0RpIt03sPQ&s=10');
        $this->createProduct('Attièkè + Cuisse + Aloco (2000 FCFA)', 'attièkè - Attièkè + Cuisse + Aloco', 'attièkè', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0LRpAN1Tm4S86or-G2Ce8GS6cIaI1E6ao0RpIt03sPQ&s=10');
        $this->createProduct('Attièkè + Cuisse + Aloco (2500 FCFA)', 'attièkè - Attièkè + Cuisse + Aloco', 'attièkè', 2500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0LRpAN1Tm4S86or-G2Ce8GS6cIaI1E6ao0RpIt03sPQ&s=10');
        $this->createProduct('Attièkè + Cuisse + Aloco (3000 FCFA)', 'attièkè - Attièkè + Cuisse + Aloco', 'attièkè', 3000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0LRpAN1Tm4S86or-G2Ce8GS6cIaI1E6ao0RpIt03sPQ&s=10');

        // ============================================================
        // 2. COUSCOUS
        // ============================================================

        // Couscous au Poisson
        $this->createProduct('Couscous au Poisson (1200 FCFA)', 'couscous - Couscous au Poisson', 'couscous', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRXRLnC_bsXDKswu9fJVDPG67gITPKiayBWB_E6i0mGOA&s=10');
        $this->createProduct('Couscous au Poisson (1500 FCFA)', 'couscous - Couscous au Poisson', 'couscous', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRXRLnC_bsXDKswu9fJVDPG67gITPKiayBWB_E6i0mGOA&s=10');
        $this->createProduct('Couscous au Poisson (2000 FCFA)', 'couscous - Couscous au Poisson', 'couscous', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRXRLnC_bsXDKswu9fJVDPG67gITPKiayBWB_E6i0mGOA&s=10');

        // Couscous à la Cuisse
        $this->createProduct('Couscous à la Cuisse (1500 FCFA)', 'couscous - Couscous à la Cuisse', 'couscous', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQYnKUF474mLDZwf5tLKOr8mea-HYbEXY_xaPcCKw1xkg&s=10');
        $this->createProduct('Couscous à la Cuisse (2000 FCFA)', 'couscous - Couscous à la Cuisse', 'couscous', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQYnKUF474mLDZwf5tLKOr8mea-HYbEXY_xaPcCKw1xkg&s=10');

        // Couscous à l'Aileron
        $this->createProduct('Couscous à l\'Aileron (1500 FCFA)', 'couscous - Couscous à l\'Aileron', 'couscous', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQwJ7Kh_EN63KPDqJRIwGCTtGoXZ3V7sVSKXYSo22falQ&s=10');
        $this->createProduct('Couscous à l\'Aileron (2000 FCFA)', 'couscous - Couscous à l\'Aileron', 'couscous', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQwJ7Kh_EN63KPDqJRIwGCTtGoXZ3V7sVSKXYSo22falQ&s=10');

        // Couscous à la Viande
        $this->createProduct('Couscous à la Viande (1500 FCFA)', 'couscous - Couscous à la Viande', 'couscous', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS0VB2MHHJiPtVzj-rNIGzGB6V0CY-gMoqEpQqzHerAKQ&s=10');
        $this->createProduct('Couscous à la Viande (2000 FCFA)', 'couscous - Couscous à la Viande', 'couscous', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS0VB2MHHJiPtVzj-rNIGzGB6V0CY-gMoqEpQqzHerAKQ&s=10');

        // ============================================================
        // 3. AKASSA
        // ============================================================

        // Akassa + Poisson
        $this->createProduct('Akassa + Poisson (1200 FCFA)', 'akassa - Akassa + Poisson', 'akassa', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR1Vuzj6knNE0ZA06G0_TsmCKObWAgHFj5GLU5RJ6qAHw&s=10');
        $this->createProduct('Akassa + Poisson (1500 FCFA)', 'akassa - Akassa + Poisson', 'akassa', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR1Vuzj6knNE0ZA06G0_TsmCKObWAgHFj5GLU5RJ6qAHw&s=10');
        $this->createProduct('Akassa + Poisson (1700 FCFA)', 'akassa - Akassa + Poisson', 'akassa', 1700, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR1Vuzj6knNE0ZA06G0_TsmCKObWAgHFj5GLU5RJ6qAHw&s=10');
        $this->createProduct('Akassa + Poisson (2000 FCFA)', 'akassa - Akassa + Poisson', 'akassa', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR1Vuzj6knNE0ZA06G0_TsmCKObWAgHFj5GLU5RJ6qAHw&s=10');

        // Akassa + Viande
        $this->createProduct('Akassa + Viande (1200 FCFA)', 'akassa - Akassa + Viande', 'akassa', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_i6y2Ro8h-mDvh1D3zP2HWoAyLd7Sto5n-6Qzns-4Uw&s=10');
        $this->createProduct('Akassa + Viande (1500 FCFA)', 'akassa - Akassa + Viande', 'akassa', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_i6y2Ro8h-mDvh1D3zP2HWoAyLd7Sto5n-6Qzns-4Uw&s=10');
        $this->createProduct('Akassa + Viande (1700 FCFA)', 'akassa - Akassa + Viande', 'akassa', 1700, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_i6y2Ro8h-mDvh1D3zP2HWoAyLd7Sto5n-6Qzns-4Uw&s=10');
        $this->createProduct('Akassa + Viande (2000 FCFA)', 'akassa - Akassa + Viande', 'akassa', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_i6y2Ro8h-mDvh1D3zP2HWoAyLd7Sto5n-6Qzns-4Uw&s=10');
        $this->createProduct('Akassa + Viande (2500 FCFA)', 'akassa - Akassa + Viande', 'akassa', 2500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_i6y2Ro8h-mDvh1D3zP2HWoAyLd7Sto5n-6Qzns-4Uw&s=10');

        // ============================================================
        // 4. RIZ
        // ============================================================

        // Riz + Fromage + Oeuf
        $this->createProduct('Riz + Fromage + Oeuf (1200 FCFA)', 'riz - Riz + Fromage + Oeuf', 'riz', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQCjeF78sRoJtGhz4Y1tdneco1Hudc3hvxd7FRh1WK-DQ&s=10');

        // Riz + Viande, Riz + Viande + Fromage, Riz + Viande + Oeuf
        $this->createProduct('Riz + Viande (1200 FCFA)', 'riz - Riz + Viande', 'riz', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTPf6PglwnopAB225PM8pX5niijLT42X4sYrBWUv_nJ1w&s=10');
        $this->createProduct('Riz + Viande + Fromage (1200 FCFA)', 'riz - Riz + Viande + Fromage', 'riz', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTPf6PglwnopAB225PM8pX5niijLT42X4sYrBWUv_nJ1w&s=10');
        $this->createProduct('Riz + Viande + Oeuf (1200 FCFA)', 'riz - Riz + Viande + Oeuf', 'riz', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTPf6PglwnopAB225PM8pX5niijLT42X4sYrBWUv_nJ1w&s=10');

        // Riz + Poisson
        $this->createProduct('Riz + Poisson (1200 FCFA)', 'riz - Riz + Poisson', 'riz', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRBCCASwPhonO9w5LUWMFQvojI3bTxNMokaqkvL21cz-g&s=10');

        // Riz + Viande (1500 FCFA)
        $this->createProduct('Riz + Viande (1500 FCFA)', 'riz - Riz + Viande', 'riz', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTPf6PglwnopAB225PM8pX5niijLT42X4sYrBWUv_nJ1w&s=10');
        $this->createProduct('Riz + Viande + Fromage (1500 FCFA)', 'riz - Riz + Viande + Fromage', 'riz', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTPf6PglwnopAB225PM8pX5niijLT42X4sYrBWUv_nJ1w&s=10');
        $this->createProduct('Riz + Viande + Oeuf (1500 FCFA)', 'riz - Riz + Viande + Oeuf', 'riz', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTPf6PglwnopAB225PM8pX5niijLT42X4sYrBWUv_nJ1w&s=10');
        $this->createProduct('Riz + Poisson (1500 FCFA)', 'riz - Riz + Poisson', 'riz', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRBCCASwPhonO9w5LUWMFQvojI3bTxNMokaqkvL21cz-g&s=10');

        // Riz + Viande (2000 FCFA)
        $this->createProduct('Riz + Viande (2000 FCFA)', 'riz - Riz + Viande', 'riz', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTPf6PglwnopAB225PM8pX5niijLT42X4sYrBWUv_nJ1w&s=10');
        $this->createProduct('Riz + Poisson (2000 FCFA)', 'riz - Riz + Poisson', 'riz', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRBCCASwPhonO9w5LUWMFQvojI3bTxNMokaqkvL21cz-g&s=10');

        // ============================================================
        // 5. PIRON
        // ============================================================

        // Piron + Poisson & Piron + Fromage + Poisson
        $this->createProduct('Piron + Poisson (1200 FCFA)', 'piron - Piron + Poisson', 'piron', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSgz2hTQupVpe6HzEA5qg8g3GzjUhiBuAs5Vz_dgkW8pQ&s=10');
        $this->createProduct('Piron + Poisson (1700 FCFA)', 'piron - Piron + Poisson', 'piron', 1700, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSgz2hTQupVpe6HzEA5qg8g3GzjUhiBuAs5Vz_dgkW8pQ&s=10');
        $this->createProduct('Piron + Fromage + Poisson (1500 FCFA)', 'piron - Piron + Fromage + Poisson', 'piron', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSgz2hTQupVpe6HzEA5qg8g3GzjUhiBuAs5Vz_dgkW8pQ&s=10');
        $this->createProduct('Piron + Fromage + Poisson (2000 FCFA)', 'piron - Piron + Fromage + Poisson', 'piron', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSgz2hTQupVpe6HzEA5qg8g3GzjUhiBuAs5Vz_dgkW8pQ&s=10');

        // Piron + Viande & Piron + Viande + Fromage
        $this->createProduct('Piron + Viande (1200 FCFA)', 'piron - Piron + Viande', 'piron', 1200, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRHTIXchIYmbRAT1SuWB5aoV1Bkso46Uobu91NlwSj3ow&s=10');
        $this->createProduct('Piron + Viande (1500 FCFA)', 'piron - Piron + Viande', 'piron', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRHTIXchIYmbRAT1SuWB5aoV1Bkso46Uobu91NlwSj3ow&s=10');
        $this->createProduct('Piron + Viande (1700 FCFA)', 'piron - Piron + Viande', 'piron', 1700, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRHTIXchIYmbRAT1SuWB5aoV1Bkso46Uobu91NlwSj3ow&s=10');
        $this->createProduct('Piron + Viande (2000 FCFA)', 'piron - Piron + Viande', 'piron', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRHTIXchIYmbRAT1SuWB5aoV1Bkso46Uobu91NlwSj3ow&s=10');
        $this->createProduct('Piron + Viande + Fromage (1500 FCFA)', 'piron - Piron + Viande + Fromage', 'piron', 1500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRHTIXchIYmbRAT1SuWB5aoV1Bkso46Uobu91NlwSj3ow&s=10');
        $this->createProduct('Piron + Viande + Fromage (2000 FCFA)', 'piron - Piron + Viande + Fromage', 'piron', 2000, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRHTIXchIYmbRAT1SuWB5aoV1Bkso46Uobu91NlwSj3ow&s=10');

        // ============================================================
        // 6. ALOCE SEUL
        // ============================================================

        $this->createProduct('Aloco seul (prix selon demande)', 'aloco - Aloco seul', 'aloco', 500, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRrrmP_usLC96gTtYlW5p7hvM9SiJRQ1u2XLR24f4OLpg&s=10');
    }

    private function createProduct($name, $description, $category, $price, $image)
    {
        Product::create([
            'name' => $name,
            'description' => $description,
            'category' => $category,
            'price' => $price,
            'image_url' => $image,
            'available' => true,
                    'is_available' => true,  // ✅ Ajouter cette ligne
        ]);
    }
}