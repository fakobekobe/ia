<?php

namespace App\Traitement\Interface;

use Symfony\Component\HttpFoundation\JsonResponse;

interface TraitementInterfaceSuite
{
    public function actionAfficher(mixed ...$donnees) : JsonResponse;
}